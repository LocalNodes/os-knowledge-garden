<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Plugin\Block;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Access\GroupRulesScope;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\group_agreements\RulesRepository;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * The member's own acceptance, beside the group's rules.
 *
 * It shows only on the rules page, only to a member of that group and only
 * while the group has rules. It reads the signed-in member's own record and
 * nobody else's, so what it holds never leaves the member who is looking.
 *
 * @Block(
 *   id = "group_agreements_acceptance",
 *   admin_label = @Translation("Your acceptance"),
 * )
 */
class AcceptancePanelBlock extends BlockBase implements ContainerFactoryPluginInterface {

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected RouteMatchInterface $routeMatch,
    protected AccountProxyInterface $currentUser,
    protected GroupRulesScope $scope,
    protected RulesRepository $repository,
    protected EntityTypeManagerInterface $entityTypeManager,
    protected DateFormatterInterface $dateFormatter,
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
      $container->get('group_agreements.scope'),
      $container->get('group_agreements.repository'),
      $container->get('entity_type.manager'),
      $container->get('date.formatter'),
    );
  }

  /**
   * {@inheritdoc}
   *
   * The block sits in a region of the theme's side column on every page, so
   * it is kept out of the region unless it has something to show: an empty
   * block would still change the page's layout.
   */
  protected function blockAccess(AccountInterface $account): AccessResultInterface {
    $allowed = $this->group() !== NULL
      && $this->scope->isMember($this->group(), $account)
      && $this->repository->current($this->group()) !== NULL;
    return AccessResult::allowedIf($allowed)
      ->addCacheContexts(['user', 'route'])
      ->addCacheTags(['group_agreements_rules_list', 'group_content_list']);
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $group = $this->group();
    $account = $this->currentUser;
    if ($group === NULL || !$this->scope->isMember($group, $account)) {
      return [];
    }
    $current = $this->repository->current($group);
    if ($current === NULL) {
      return [];
    }

    $build = [
      '#cache' => [
        'contexts' => ['user', 'route', 'timezone'],
        'tags' => array_merge($group->getCacheTags(), $current->getCacheTags(), [
          'group_agreements_rules_list',
          'group_agreements_acceptance_list',
          'group_content_list',
        ]),
      ],
    ];
    // The side column's merged card gives its blocks no padding of their own,
    // so the content sits in the stock card block that does.
    $build['card'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['card__block']],
    ];
    $card = &$build['card'];
    $card['heading'] = [
      '#type' => 'html_tag',
      '#tag' => 'h3',
      '#value' => $this->t('Your acceptance'),
    ];

    $latest = $this->repository->latestAcceptance($group, $account);
    if ($latest === NULL) {
      $card['state'] = [
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => $this->t("You haven't accepted these rules."),
      ];
      unset($card);
      return $build;
    }

    $accepted = $this->entityTypeManager->getStorage('group_agreements_rules')->load((int) $latest->getRulesId());
    $card['record'] = [
      '#type' => 'inline_template',
      '#template' => '<dl><dt>{{ member_label }}</dt><dd>{{ member }}</dd><dt>{{ rules_label }}</dt><dd>{{ rules }}</dd><dt>{{ time_label }}</dt><dd>{{ time }}</dd></dl>',
      '#context' => [
        'member_label' => $this->t('Member'),
        'member' => $account->getDisplayName(),
        'rules_label' => $this->t('Rules'),
        'rules' => $accepted instanceof GroupRules ? $accepted->getName() : '',
        'time_label' => $this->t('Accepted on'),
        'time' => $this->dateFormatter->format($latest->getCreatedTime(), 'custom', 'F j, Y, g:i a T'),
      ],
    ];
    $is_current = (int) $latest->getRulesId() === (int) $current->id();
    $card['state'] = [
      '#type' => 'html_tag',
      '#tag' => 'p',
      '#value' => $is_current
        ? $this->t("You can read your acceptance here. Organisers can read the group's list.")
        : $this->t("You haven't accepted @current.", ['@current' => $current->getName()]),
    ];
    // The line about who can read the record is a stock hint; the line about
    // missing rules keeps the body size.
    if ($is_current) {
      $card['state']['#attributes'] = ['class' => ['help-block']];
    }
    unset($card);
    return $build;
  }

  /**
   * The group of the rules page being shown, when this is that page.
   */
  private function group(): ?GroupInterface {
    if ($this->routeMatch->getRouteName() !== 'group_agreements.rules') {
      return NULL;
    }
    $group = $this->routeMatch->getParameter('group');
    return $group instanceof GroupInterface ? $group : NULL;
  }

}
