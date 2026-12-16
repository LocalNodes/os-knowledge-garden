<?php

namespace Drupal\boulder_demo\Plugin\DemoContent;

use Drupal\localnodes_messages\DemoContent\PrivateMessageDemoContent;

/**
 * Private message threads between demo members.
 *
 * @DemoContent(
 *   id = "boulder_private_message",
 *   label = @Translation("Private message thread"),
 *   source = "content/entity/private-message.yml",
 *   entity_type = "private_message_thread"
 * )
 */
class BoulderPrivateMessage extends PrivateMessageDemoContent {

}
