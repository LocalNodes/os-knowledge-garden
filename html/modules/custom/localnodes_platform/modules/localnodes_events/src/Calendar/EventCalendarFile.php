<?php

declare(strict_types=1);

namespace Drupal\localnodes_events\Calendar;

use Drupal\Component\Utility\Html;
use Drupal\Component\Utility\Unicode;
use Drupal\node\NodeInterface;
use Drupal\social_event\Entity\Node\EventInterface;

/**
 * Builds one event's calendar file (RFC 5545) from the event itself.
 *
 * The times are written as wall-clock times in the zone the caller passes,
 * with that zone's block, so a calendar app shows the right hour.
 */
final class EventCalendarFile {

  /** Field dates are stored in UTC. */
  private const STORAGE_ZONE = 'UTC';

  /** The description's text is cut at this many characters. */
  private const DESCRIPTION_LIMIT = 500;

  /**
   * The calendar file for an event, in the given zone.
   *
   * @param \Drupal\node\NodeInterface $event
   *   The event.
   * @param string $zone
   *   A PHP time zone name: the zone of the person the file is for.
   * @param \DateTimeInterface|null $now
   *   The time the file is made; now when not given.
   */
  public static function build(NodeInterface $event, string $zone, ?\DateTimeInterface $now = NULL): string {
    $tz = new \DateTimeZone($zone);
    $url = $event->toUrl('canonical', ['absolute' => TRUE])->toString();
    $host = parse_url($url, PHP_URL_HOST) ?: 'localhost';
    $now = \DateTimeImmutable::createFromInterface($now ?? new \DateTimeImmutable())->setTimezone(new \DateTimeZone('UTC'));

    $start = self::storedDate($event, 'field_event_date');
    $end = self::storedDate($event, 'field_event_date_end');
    $all_day = self::first($event, 'field_event_all_day') === '1';

    $lines = [
      'BEGIN:VCALENDAR',
      'VERSION:2.0',
      'PRODID:-//LocalNodes//Event calendar//EN',
      'CALSCALE:GREGORIAN',
      'METHOD:PUBLISH',
    ];
    if ($start !== NULL && !$all_day) {
      array_push($lines, ...self::timeZoneBlock($tz, $start, $end ?? $start));
    }
    $lines[] = 'BEGIN:VEVENT';
    $lines[] = 'UID:' . $event->id() . '@' . $host;
    $lines[] = 'DTSTAMP:' . $now->format('Ymd\THis\Z');
    if ($start !== NULL) {
      if ($all_day) {
        // As Open Social shows them: the stored day, ending the next day.
        $lines[] = 'DTSTART;VALUE=DATE:' . $start->format('Ymd');
        $lines[] = 'DTEND;VALUE=DATE:' . ($end ?? $start)->modify('+1 day')->format('Ymd');
      }
      else {
        $lines[] = 'DTSTART' . self::localTime($start, $tz);
        // No end given: none written (an end equal to the start is invalid).
        if ($end !== NULL && $end > $start) {
          $lines[] = 'DTEND' . self::localTime($end, $tz);
        }
      }
    }
    $lines[] = 'SUMMARY:' . self::text((string) $event->label());
    $location = self::location($event);
    if ($location !== '') {
      $lines[] = 'LOCATION:' . self::text($location);
    }
    $lines[] = 'DESCRIPTION:' . self::text(self::description($event, $url));
    $lines[] = 'URL:' . $url;
    $lines[] = 'END:VEVENT';
    $lines[] = 'END:VCALENDAR';

    return implode('', array_map(static fn (string $line): string => self::fold($line) . "\r\n", $lines));
  }

  /**
   * A time as ';TZID=<zone>:<wall clock>', or ':<UTC>Z' in a repeated hour.
   *
   * A wall-clock time in the hour that repeats when the clocks go back is read
   * as its first occurrence, so the second one is written in UTC.
   */
  private static function localTime(\DateTimeImmutable $instant, \DateTimeZone $tz): string {
    $wall = $instant->setTimezone($tz)->format('Ymd\THis');
    $read_back = \DateTimeImmutable::createFromFormat('Ymd\THis', $wall, $tz);
    if ($read_back === FALSE || $read_back->getTimestamp() !== $instant->getTimestamp()) {
      return ':' . $instant->setTimezone(new \DateTimeZone('UTC'))->format('Ymd\THis\Z');
    }
    return ';TZID=' . $tz->getName() . ':' . $wall;
  }

  /**
   * The place: its name, then the address, empty parts left out.
   */
  private static function location(NodeInterface $event): string {
    if ($event instanceof EventInterface && $event->isOnline()) {
      return 'Online';
    }
    $address = $event->hasField('field_event_address') ? ($event->get('field_event_address')->getValue()[0] ?? []) : [];
    $state_postal = trim(($address['administrative_area'] ?? '') . ' ' . ($address['postal_code'] ?? ''));
    $parts = [
      self::first($event, 'field_event_location'),
      $address['address_line1'] ?? '',
      $address['address_line2'] ?? '',
      $address['locality'] ?? '',
      $state_postal,
      $address['country_code'] ?? '',
    ];
    return implode(', ', array_filter(array_map(static fn ($part): string => trim((string) $part), $parts), static fn (string $part): bool => $part !== ''));
  }

  /**
   * The body as plain text, cut on a word, then the event's address.
   */
  private static function description(NodeInterface $event, string $url): string {
    $html = self::first($event, 'body');
    // Paragraph and line breaks become new lines before the tags go.
    $html = preg_replace('#<br\s*/?>|</(p|div|li|h[1-6])>#i', "\n", $html);
    $text = Html::decodeEntities(strip_tags($html));
    $text = preg_replace("/[ \t\x{00A0}]+/u", ' ', $text);
    $text = trim(preg_replace("/\s*\n\s*/", "\n", $text));
    $text = Unicode::truncate($text, self::DESCRIPTION_LIMIT, TRUE, TRUE);
    $link = 'See the event: ' . $url;
    return $text === '' ? $link : $text . "\n\n" . $link;
  }

  /**
   * The zone's block: its rules around the event's dates.
   *
   * One observance for the state a year before the start, then one per change
   * up to a year after the end, so a zone without daylight time still has one.
   */
  private static function timeZoneBlock(\DateTimeZone $tz, \DateTimeImmutable $start, \DateTimeImmutable $end): array {
    $from = $start->modify('-1 year')->getTimestamp();
    $transitions = $tz->getTransitions($from, $end->modify('+1 year')->getTimestamp()) ?: [];
    if ($transitions === []) {
      $offset = $tz->getOffset($start);
      $transitions = [['ts' => $from, 'offset' => $offset, 'isdst' => FALSE, 'abbr' => $start->setTimezone($tz)->format('T')]];
    }
    $lines = ['BEGIN:VTIMEZONE', 'TZID:' . $tz->getName()];
    $previous = $transitions[0]['offset'];
    foreach ($transitions as $transition) {
      $kind = $transition['isdst'] ? 'DAYLIGHT' : 'STANDARD';
      // The local time the change happens, in the offset in force before it.
      $local = (new \DateTimeImmutable('@' . ($transition['ts'] + $previous)))->format('Ymd\THis');
      array_push($lines,
        'BEGIN:' . $kind,
        'DTSTART:' . $local,
        'TZOFFSETFROM:' . self::offset($previous),
        'TZOFFSETTO:' . self::offset($transition['offset']),
        'TZNAME:' . self::text((string) $transition['abbr']),
        'END:' . $kind,
      );
      $previous = $transition['offset'];
    }
    $lines[] = 'END:VTIMEZONE';
    return $lines;
  }

  private static function offset(int $seconds): string {
    $sign = $seconds < 0 ? '-' : '+';
    $seconds = abs($seconds);
    return sprintf('%s%02d%02d', $sign, intdiv($seconds, 3600), intdiv($seconds % 3600, 60));
  }

  private static function storedDate(NodeInterface $event, string $field): ?\DateTimeImmutable {
    $value = self::first($event, $field);
    return $value === '' ? NULL : new \DateTimeImmutable($value, new \DateTimeZone(self::STORAGE_ZONE));
  }

  /**
   * A field's first stored value, or ''.
   */
  private static function first(NodeInterface $event, string $field): string {
    if (!$event->hasField($field)) {
      return '';
    }
    return (string) ($event->get($field)->getValue()[0]['value'] ?? '');
  }

  /**
   * A TEXT value escaped per RFC 5545 section 3.3.11.
   */
  private static function text(string $value): string {
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    return strtr($value, ['\\' => '\\\\', ';' => '\;', ',' => '\,', "\n" => '\n']);
  }

  /**
   * Folds a content line at 75 octets, never inside a character.
   */
  private static function fold(string $line): string {
    $out = [];
    $limit = 75;
    while (strlen($line) > $limit) {
      $piece = mb_strcut($line, 0, $limit, 'UTF-8');
      $out[] = $piece;
      $line = substr($line, strlen($piece));
      // Each continuation line starts with a space, which counts.
      $limit = 74;
    }
    $out[] = $line;
    return implode("\r\n ", $out);
  }

}
