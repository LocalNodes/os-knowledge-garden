<?php

declare(strict_types=1);

namespace Drupal\localnodes_messages;

use Drupal\Core\StringTranslation\Translator\StaticTranslation;

/**
 * Plain English words for the private message screens.
 *
 * Open Social and the private message module label these screens "Inbox",
 * "Private message" and "Create Private Message". Members read "Messages"
 * and "Write a message" instead, and the public box on a member's profile
 * says it is public. The words come from several modules and
 * templates through the translation system, so they are replaced there, in
 * English only; a site in another language keeps its own translations.
 */
final class PlainWords extends StaticTranslation {

  /**
   * Source text => the words members see.
   */
  public const WORDS = [
    'Inbox' => 'Messages',
    'Private message' => 'Write a message',
    'Create Private Message' => 'Write a message',
    // The profile page's post box is public; with private messages on the
    // site, "Leave a message to" read as if it were one of them.
    'Leave a message to @name' => "Write on @name's profile, where others can read it",
    'The member(s) of the private message thread. Add multiple members by seperating them with a comma.' => 'Who to write to. To write to several people, separate their names with commas.',
  ];

  /**
   * {@inheritdoc}
   */
  protected function getLanguage($langcode) {
    if ($langcode !== 'en') {
      return [];
    }
    $words = [];
    foreach (self::WORDS as $source => $plain) {
      $words[$source] = $plain;
      // Twig "trans" blocks keep the spaces around their text.
      $words[' ' . $source . ' '] = $plain;
    }
    return ['' => $words];
  }

}
