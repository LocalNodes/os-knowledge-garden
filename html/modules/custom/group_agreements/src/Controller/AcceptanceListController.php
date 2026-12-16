<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Url;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\RulesRepository;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * The organiser's list of who accepted which rules, and when.
 *
 * One stock table: member, rules and time, newest first, current members
 * only. It carries no address, no count and no status of anyone who is not
 * listed. Who may open it is decided by the route's access check.
 */
final class AcceptanceListController extends ControllerBase {

  public function __construct(
    private readonly RulesRepository $repository,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('group_agreements.repository'),
      $container->get('date.formatter'),
    );
  }

  /**
   * Lists the group's acceptances.
   */
  public function view(GroupInterface $group): array {
    $build = [
      '#cache' => [
        'contexts' => ['user', 'timezone'],
        'tags' => array_merge($group->getCacheTags(), [
          'group_agreements_rules_list',
          'group_agreements_acceptance_list',
          'group_content_list',
        ]),
      ],
    ];
    $build['heading'] = [
      '#type' => 'page_title',
      '#title' => $this->t('Rules Acceptance'),
    ];
    $build['intro'] = [
      '#type' => 'html_tag',
      '#tag' => 'p',
      '#value' => $this->t('Organisers can read this list. Members can read their own acceptance on the rules page.'),
    ];
    $build['back'] = [
      '#type' => 'link',
      '#title' => $this->t('Back to rules'),
      '#url' => Url::fromRoute('group_agreements.rules', ['group' => $group->id()]),
      '#attributes' => ['class' => ['btn', 'btn-default']],
    ];
    $build['scroll'] = [
      '#type' => 'html_tag',
      '#tag' => 'p',
      '#value' => $this->t('Scroll sideways if needed to see rules and dates.'),
      '#attributes' => ['class' => ['help-block']],
    ];

    $users = $this->entityTypeManager()->getStorage('user');
    $rules_storage = $this->entityTypeManager()->getStorage('group_agreements_rules');
    $rows = [];
    foreach ($this->repository->acceptances($group) as $acceptance) {
      $member = $users->load($acceptance->getOwnerId());
      $rules = $rules_storage->load((int) $acceptance->getRulesId());
      if ($member === NULL || $rules === NULL) {
        continue;
      }
      $rows[] = [
        $member->getDisplayName(),
        $rules->label(),
        $this->dateFormatter->format($acceptance->getCreatedTime(), 'custom', 'F j, Y, g:i a T'),
      ];
    }
    // The theme's table template wraps the table in a sideways-scrolling box;
    // the cells keep to one line, so the table grows inside that box.
    $build['table'] = [
      '#type' => 'table',
      '#attributes' => ['class' => ['text-nowrap']],
      '#header' => [$this->t('Member'), $this->t('Rules'), $this->t('Accepted on')],
      '#rows' => $rows,
      '#empty' => $this->t('Nobody has accepted these rules yet.'),
    ];
    return $build;
  }

}
