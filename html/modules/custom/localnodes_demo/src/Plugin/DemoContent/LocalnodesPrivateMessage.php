<?php

namespace Drupal\localnodes_demo\Plugin\DemoContent;

use Drupal\localnodes_messages\DemoContent\PrivateMessageDemoContent;

/**
 * Private message threads between demo members.
 *
 * @DemoContent(
 *   id = "localnodes_private_message",
 *   label = @Translation("Private message thread"),
 *   source = "content/entity/private-message.yml",
 *   entity_type = "private_message_thread"
 * )
 */
class LocalnodesPrivateMessage extends PrivateMessageDemoContent {

}
