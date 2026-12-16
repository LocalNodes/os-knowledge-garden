<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\Core\Url;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\RulesRepository;
use Drupal\node\NodeInterface;
use Drupal\social_group\CurrentGroupProviderInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Asks a member to read and accept the group's current rules.
 *
 * It shows on the group's own pages, and on a topic or event inside the group,
 * to a member who has not accepted the current rules. It never shows on the
 * rules pages, outside the group, or to anyone who is not a member. Nothing
 * here checks whether the member may post: the prompt asks and waits for
 * nothing.
 *
 * @Block(
 *   id = "group_agreements_prompt",
 *   admin_label = @Translation("Group rules prompt"),
 * )
 */
class RulesPromptBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The group's topics page, where posting sits beside the prompt.
   */
  private const TOPICS_ROUTE = 'view.group_topics.page_group_topics';

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected RouteMatchInterface $routeMatch,
    protected AccountProxyInterface $currentUser,
    protected RulesRepository $repository,
    protected CurrentGroupProviderInterface $currentGroupProvider,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('current_route_match'),
      $container->get('current_user'),
      $container->get('group_agreements.repository'),
      $container->get('social_group.current_group_provider'),
    );
  }

  /**
   * {@inheritdoc}
   *
   * Stated on the plugin as well as on the build, because an empty build only
   * carries what the plugin says: without it, the empty answer given to one
   * person on one page could be served to a member who needs the prompt.
   */
  public function getCacheContexts(): array {
    return array_merge(parent::getCacheContexts(), ['user', 'route']);
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheTags(): array {
    return array_merge(parent::getCacheTags(), [
      'group_agreements_rules_list',
      'group_agreements_acceptance_list',
      'group_content_list',
    ]);
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $route = (string) $this->routeMatch->getRouteName();
    // The rules pages show the member's own state themselves.
    if (str_starts_with($route, 'group_agreements.')) {
      return [];
    }
    $group = $this->group();
    if ($group === NULL || !$this->repository->needsAcceptance($group, $this->currentUser)) {
      return [];
    }
    $current = $this->repository->current($group);
    if ($current === NULL) {
      return [];
    }

    $latest = $this->repository->latestAcceptance($group, $this->currentUser);
    $message = $latest !== NULL
      ? $this->t('The group rules have changed. Please read and accept <strong>@name</strong>.', ['@name' => $current->getName()])
      : $this->t('Please read and accept <strong>@name</strong>.', ['@name' => $current->getName()]);

    $build = [
      '#cache' => [
        'contexts' => ['user', 'route'],
        'tags' => array_merge($group->getCacheTags(), $current->getCacheTags()),
      ],
    ];
    // Open Social's information message holds the words and the button, as
    // one message printed whole inside the box.
    $build['message'] = [
      '#theme' => 'status_messages',
      '#message_list' => [
        'info' => [
          [
            'words' => [
              '#type' => 'html_tag',
              '#tag' => 'p',
              '#value' => $message,
            ],
            'read' => [
              '#prefix' => '<p>',
              '#suffix' => '</p>',
              'link' => [
                '#type' => 'link',
                '#title' => $this->t('Read the rules'),
                '#url' => Url::fromRoute('group_agreements.rules', ['group' => $group->id()]),
                '#attributes' => ['class' => ['btn', 'btn-default']],
              ],
            ],
          ],
        ],
      ],
      '#status_headings' => ['info' => $this->t('Informative message')],
    ];
    if ($route === self::TOPICS_ROUTE) {
      $build['posting'] = [
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => $this->t('You can keep posting while you read the new rules.'),
      ];
    }
    return $build;
  }

  /**
   * The group the page belongs to: its own page, or a topic or event in it.
   *
   * The provider reads a node's group only when it is handed the node.
   */
  private function group(): ?GroupInterface {
    $node = $this->routeMatch->getParameter('node');
    return $this->currentGroupProvider->getCurrentGroup($node instanceof NodeInterface ? $node : NULL);
  }

}
