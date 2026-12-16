<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_events\Unit;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Url;
use Drupal\localnodes_events\Calendar\EventCalendarFile;
use Drupal\social_event\Entity\Node\EventInterface;
use Drupal\Tests\UnitTestCase;

/**
 * The calendar file is built from the event itself.
 *
 * The event is shaped like the one a reader downloaded on 11-26
 * (lead-handoff/events-pilot-walk/event-39.ics): that file had no place name
 * and carried HTML in its description.
 *
 * @group localnodes_events
 */
final class EventCalendarFileTest extends UnitTestCase {

  private const URL = 'https://pilot.example.org/node/39';

  /**
   * The reader's event: a place, an address, an HTML body, 18:30 to 20:00.
   */
  private function readersEvent(array $override = [], bool $online = FALSE): EventInterface {
    $fields = $override + [
      'title' => 'Evening walk-and-talk by the creek',
      'field_event_location' => [['value' => 'Willowbend footbridge, north end']],
      'field_event_address' => [[
        'address_line1' => '100 Example Creek Road',
        'address_line2' => '',
        'locality' => 'Springfield',
        'administrative_area' => 'CO',
        'postal_code' => '80000',
        'country_code' => 'US',
      ],
      ],
      'body' => [[
        'value' => '<p>A slow evening walk along the creek &amp; a talk about the trail. Read more on the <a href="https://pilot.example.org/node/39">event</a>.</p>',
        'format' => 'basic_html',
      ],
      ],
      // Stored in UTC: 18:30 to 20:00 in Denver on 12 December (MST, -7).
      'field_event_date' => [['value' => '2026-12-13T01:30:00']],
      'field_event_date_end' => [['value' => '2026-12-13T03:00:00']],
      'field_event_all_day' => [['value' => '0']],
    ];
    $event = $this->createMock(EventInterface::class);
    $event->method('id')->willReturn('39');
    $event->method('label')->willReturn($fields['title']);
    $event->method('isOnline')->willReturn($online);
    $event->method('hasField')->willReturnCallback(fn (string $name): bool => array_key_exists($name, $fields));
    $event->method('get')->willReturnCallback(function (string $name) use ($fields) {
      $list = $this->createMock(FieldItemListInterface::class);
      $value = $fields[$name] ?? [];
      $list->method('getValue')->willReturn($value);
      $list->method('isEmpty')->willReturn($value === []);
      return $list;
    });
    $url = $this->createMock(Url::class);
    $url->method('toString')->willReturn(self::URL);
    $event->method('toUrl')->willReturn($url);
    return $event;
  }

  /**
   * The file's lines, unfolded, without the CRLF.
   */
  private static function unfold(string $ics): array {
    return explode("\r\n", rtrim(str_replace("\r\n ", '', $ics), "\r\n"));
  }

  /**
   * A property of the event (not of the zone block), unfolded.
   */
  private static function line(string $ics, string $name): ?string {
    $lines = self::unfold($ics);
    foreach (array_slice($lines, (int) array_search('BEGIN:VEVENT', $lines, TRUE)) as $line) {
      if (preg_match('/^' . preg_quote($name, '/') . '[;:]/', $line)) {
        return $line;
      }
    }
    return NULL;
  }

  /**
   * The start as a UTC timestamp, read back from DTSTART;TZID=...
   */
  private static function startInstant(string $ics): int {
    $line = self::line($ics, 'DTSTART');
    self::assertMatchesRegularExpression('/^DTSTART;TZID=([^:;]+):(\d{8}T\d{6})$/', $line, 'Local wall-clock start with a zone, no Z.');
    preg_match('/^DTSTART;TZID=([^:;]+):(\d{8}T\d{6})$/', $line, $m);
    return \DateTimeImmutable::createFromFormat('Ymd\THis', $m[2], new \DateTimeZone($m[1]))->getTimestamp();
  }

  /**
   * The instant of DTSTART or DTEND as the file's own VTIMEZONE defines it.
   *
   * Reads the observances written in the file (not PHP's zone database): the
   * last change at or before the wall-clock time gives the offset.
   */
  private static function instantFromFile(string $ics, string $name): int {
    $line = self::line($ics, $name);
    if (preg_match('/^' . $name . ':(\d{8}T\d{6})Z$/', $line, $m)) {
      return \DateTimeImmutable::createFromFormat('Ymd\THis', $m[1], new \DateTimeZone('UTC'))->getTimestamp();
    }
    self::assertMatchesRegularExpression('/^' . $name . ';TZID=[^:]+:\d{8}T\d{6}$/', $line);
    $wall = substr($line, -15);
    preg_match_all('/BEGIN:(?:STANDARD|DAYLIGHT)\r\nDTSTART:(\d{8}T\d{6})\r\nTZOFFSETFROM:[+-]\d{4}\r\nTZOFFSETTO:([+-])(\d{2})(\d{2})/', $ics, $observances, PREG_SET_ORDER);
    self::assertNotEmpty($observances, 'The file has its zone rules.');
    $offset = NULL;
    foreach ($observances as [, $from, $sign, $h, $mm]) {
      if (strcmp($from, $wall) <= 0) {
        $offset = ($sign === '-' ? -1 : 1) * ((int) $h * 3600 + (int) $mm * 60);
      }
    }
    self::assertNotNull($offset, 'An observance starts before ' . $wall);
    return \DateTimeImmutable::createFromFormat('Ymd\THis', $wall, new \DateTimeZone('UTC'))->getTimestamp() - $offset;
  }

  public function testTheFilesOwnZoneRulesGiveTheRightInstant(): void {
    $cases = [
      // [stored UTC start, zone]: winter, summer, a zone with no daylight time.
      ['2026-12-13T01:30:00', 'America/Denver'],
      ['2027-07-10T01:30:00', 'America/Denver'],
      ['2027-07-10T01:30:00', 'America/New_York'],
      ['2027-03-14T09:30:00', 'America/Denver'],
      ['2027-07-10T01:30:00', 'America/Phoenix'],
      ['2027-07-10T01:30:00', 'UTC'],
      // Both occurrences of the repeated hour when Denver's clocks go back.
      ['2027-11-07T07:30:00', 'America/Denver'],
      ['2027-11-07T08:30:00', 'America/Denver'],
    ];
    foreach ($cases as [$start, $zone]) {
      $end = (new \DateTimeImmutable($start . 'Z'))->modify('+90 minutes')->format('Y-m-d\TH:i:s');
      $ics = EventCalendarFile::build($this->readersEvent([
        'field_event_date' => [['value' => $start]],
        'field_event_date_end' => [['value' => $end]],
      ]), $zone);
      $this->assertSame(strtotime($start . 'Z'), self::instantFromFile($ics, 'DTSTART'), "start $start in $zone");
      $this->assertSame(strtotime($end . 'Z'), self::instantFromFile($ics, 'DTEND'), "end $end in $zone");
    }
  }

  public function testAnEventWithoutAnEndHasNoEndTime(): void {
    $ics = EventCalendarFile::build($this->readersEvent(['field_event_date_end' => []]), 'America/Denver');
    $this->assertSame('DTSTART;TZID=America/Denver:20261212T183000', self::line($ics, 'DTSTART'));
    $this->assertNull(self::line($ics, 'DTEND'));
  }

  public function testTheReadersEventCarriesThePlaceAndPlainText(): void {
    $ics = EventCalendarFile::build($this->readersEvent(), 'America/Denver');

    $this->assertStringStartsWith("BEGIN:VCALENDAR\r\n", $ics);
    $this->assertStringEndsWith("END:VCALENDAR\r\n", $ics);
    $this->assertSame(1, substr_count($ics, 'BEGIN:VEVENT'));
    $this->assertSame('SUMMARY:Evening walk-and-talk by the creek', self::line($ics, 'SUMMARY'));
    // The reader's first fault: the place name was missing.
    $this->assertSame('LOCATION:Willowbend footbridge\, north end\, 100 Example Creek Road\, Springfield\, CO 80000\, US', self::line($ics, 'LOCATION'));
    // The reader's second fault: HTML in the description.
    $description = self::line($ics, 'DESCRIPTION');
    $this->assertStringNotContainsString('<', $description);
    $this->assertStringContainsString('creek & a talk', $description);
    $this->assertStringEndsWith('\n\nSee the event: ' . self::URL, $description);
    $this->assertSame('URL:' . self::URL, self::line($ics, 'URL'));
    $this->assertSame('UID:39@pilot.example.org', self::line($ics, 'UID'));
    $this->assertMatchesRegularExpression('/^DTSTAMP:\d{8}T\d{6}Z$/', self::line($ics, 'DTSTAMP'));
    $this->assertSame('DTSTART;TZID=America/Denver:20261212T183000', self::line($ics, 'DTSTART'));
    $this->assertSame('DTEND;TZID=America/Denver:20261212T200000', self::line($ics, 'DTEND'));
    // A matching zone block comes before the event.
    $this->assertMatchesRegularExpression('/BEGIN:VTIMEZONE\r\nTZID:America\/Denver\r\n.*BEGIN:STANDARD.*END:VTIMEZONE\r\nBEGIN:VEVENT/s', $ics);
    // Every line ends in CRLF: no bare newline anywhere.
    $this->assertSame(0, preg_match("/(?<!\r)\n/", $ics));
  }

  public function testTextIsEscaped(): void {
    $ics = EventCalendarFile::build($this->readersEvent(['title' => "Walk, talk; then\ntea \\ cake"]), 'America/Denver');
    $this->assertSame('SUMMARY:Walk\, talk\; then\ntea \\\\ cake', self::line($ics, 'SUMMARY'));
  }

  public function testLongLinesFoldAt75OctetsWithoutSplittingCharacters(): void {
    $body = str_repeat('Café crème au bord du ruisseau — ', 10);
    $ics = EventCalendarFile::build($this->readersEvent(['body' => [['value' => "<p>$body</p>", 'format' => 'basic_html']]]), 'America/Denver');
    foreach (explode("\r\n", $ics) as $physical) {
      $this->assertLessThanOrEqual(75, strlen($physical), $physical);
      $this->assertTrue(mb_check_encoding($physical, 'UTF-8'), 'A folded line never splits a character.');
    }
    $this->assertStringContainsString('Café crème au bord du ruisseau', self::line($ics, 'DESCRIPTION'));
  }

  public function testTheDescriptionIsCutAt500CharactersOnAWord(): void {
    $body = str_repeat('word ', 300);
    $ics = EventCalendarFile::build($this->readersEvent(['body' => [['value' => $body, 'format' => 'basic_html']]]), 'America/Denver');
    $description = substr(self::line($ics, 'DESCRIPTION'), strlen('DESCRIPTION:'));
    [$text] = explode('\n\nSee the event:', $description);
    $this->assertLessThanOrEqual(500, mb_strlen($text));
    $this->assertMatchesRegularExpression('/word…$/u', $text);
  }

  public function testAnOnlineEventSaysOnline(): void {
    $ics = EventCalendarFile::build($this->readersEvent([], TRUE), 'America/Denver');
    $this->assertSame('LOCATION:Online', self::line($ics, 'LOCATION'));
  }

  public function testAnAllDayEventUsesDates(): void {
    $ics = EventCalendarFile::build($this->readersEvent([
      'field_event_all_day' => [['value' => '1']],
      'field_event_date' => [['value' => '2026-12-12T00:00:00']],
      'field_event_date_end' => [['value' => '2026-12-12T00:00:00']],
    ]), 'America/Denver');
    $this->assertSame('DTSTART;VALUE=DATE:20261212', self::line($ics, 'DTSTART'));
    $this->assertSame('DTEND;VALUE=DATE:20261213', self::line($ics, 'DTEND'));
  }

  public function testTheSameInstantInTwoZones(): void {
    $denver = EventCalendarFile::build($this->readersEvent(), 'America/Denver');
    $new_york = EventCalendarFile::build($this->readersEvent(), 'America/New_York');
    $this->assertSame('DTSTART;TZID=America/New_York:20261212T203000', self::line($new_york, 'DTSTART'));
    $this->assertSame(self::startInstant($denver), self::startInstant($new_york));
    $this->assertSame(strtotime('2026-12-13T01:30:00Z'), self::startInstant($denver));
    $this->assertStringContainsString("BEGIN:VTIMEZONE\r\nTZID:America/New_York\r\n", $new_york);
  }

  public function testAZoneWithoutDaylightTimeStillHasAZoneBlock(): void {
    $ics = EventCalendarFile::build($this->readersEvent(), 'America/Phoenix');
    $this->assertSame('DTSTART;TZID=America/Phoenix:20261212T183000', self::line($ics, 'DTSTART'));
    $this->assertMatchesRegularExpression("/TZID:America\/Phoenix\r\nBEGIN:STANDARD\r\n.*TZOFFSETTO:-0700/s", $ics);
  }

}
