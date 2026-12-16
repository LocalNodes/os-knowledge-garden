<?php

namespace Drupal\neighbors_demo\Plugin\DemoContent;

use Drupal\localnodes_messages\DemoContent\PrivateMessageDemoContent;
use Drupal\neighbors_demo\FillsSiteName;

/**
 * Private message threads between demo members.
 *
 * @DemoContent(
 *   id = "neighbors_private_message",
 *   label = @Translation("Private message thread"),
 *   source = "content/entity/private-message.yml",
 *   entity_type = "private_message_thread"
 * )
 */
class NeighborsPrivateMessage extends PrivateMessageDemoContent {

  use FillsSiteName;

}
