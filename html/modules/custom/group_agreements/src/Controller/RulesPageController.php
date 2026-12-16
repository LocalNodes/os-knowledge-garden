<?php

declare(strict_types=1);

namespace Drupal\group_agreements\Controller;

use Drupal\Component\Utility\Html;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Url;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Access\GroupRulesScope;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\group_agreements\Form\AcceptRulesForm;
use Drupal\group_agreements\RulesRepository;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * The page where a group's current rules are read and accepted.
 *
 * Built from stock render elements only: no module CSS, library or template.
 */
final class RulesPageController extends ControllerBase {

  public function __construct(
    private readonly RulesRepository $repository,
    private readonly GroupRulesScope $scope,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('group_agreements.repository'),
      $container->get('group_agreements.scope'),
      $container->get('date.formatter'),
    );
  }

  /**
   * Shows the current rules and, for a member who has not accepted, the form.
   *
   * An organiser also gets "Publish rules" and "Rules acceptance" before the
   * rules. A member whose latest acceptance is of earlier rules is told so at
   * the top, as part of the page and not through the session's messages, so a
   * cached page never carries another person's words.
   */
  public function view(GroupInterface $group): array {
    $account = $this->currentUser();
    $rules = $this->repository->current($group);
    $organiser = $this->scope->publishAccess($group, $account)->isAllowed();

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

    if ($rules === NULL) {
      $build['heading'] = [
        '#type' => 'page_title',
        '#title' => $this->t('Group Rules'),
      ];
      $build['empty'] = [
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => $organiser
          ? $this->t('This group has no written rules yet. When the group has agreed its rules, publish them here.')
          : $this->t('This group has no written rules yet.'),
      ];
      if ($organiser) {
        $build['publish'] = $this->actionLink($this->t('Publish rules'), 'group_agreements.publish', $group);
      }
      return $build;
    }

    $build['#cache']['tags'] = array_merge($build['#cache']['tags'], $rules->getCacheTags());

    $earlier = $this->earlierAcceptance($group, $rules, $account);
    if ($earlier !== NULL) {
      $build['state'] = [
        '#theme' => 'status_messages',
        '#message_list' => [
          'info' => [
            $this->t('You accepted @earlier. Please read and accept <strong>@current</strong>.', [
              '@earlier' => $earlier,
              '@current' => $rules->getName(),
            ]),
          ],
        ],
        '#status_headings' => ['info' => $this->t('Informative message')],
      ];
    }

    $build['heading'] = [
      '#type' => 'page_title',
      '#title' => $this->t('Group Rules'),
    ];

    if ($organiser) {
      $build['organiser'] = [
        '#type' => 'container',
        'publish' => $this->actionLink($this->t('Publish rules'), 'group_agreements.publish', $group),
        'acceptances' => $this->actionLink($this->t('Rules acceptance'), 'group_agreements.acceptances', $group),
      ];
    }

    // The rules sit in one stock card: Open Social draws a card only for
    // side-column blocks, so the page's main column gets the same class pair.
    // The name is the card's title and comes before the card block.
    $build['rules'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['card']],
      'name' => [
        '#type' => 'html_tag',
        '#tag' => 'h2',
        '#value' => Html::escape($rules->getName()),
        '#attributes' => ['class' => ['card__title']],
      ],
      'block' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['card__block']],
      ],
    ];
    $card = &$build['rules']['block'];

    // Facts about this revision sit together under the name, in a stock
    // description list drawn as a hint: each label is the list's bold term and
    // the organiser's words are its plain description, so the rules text below
    // stays the strongest part of the card. A recorded group decision joins
    // this list when group decisions exist; until then only the note is shown.
    $card['meta'] = [
      '#type' => 'html_tag',
      '#tag' => 'dl',
      '#attributes' => ['class' => ['help-block']],
      'published_label' => [
        '#type' => 'html_tag',
        '#tag' => 'dt',
        '#value' => $this->t('Published'),
      ],
      'published' => [
        '#type' => 'html_tag',
        '#tag' => 'dd',
        '#value' => Html::escape($this->dateFormatter->format($rules->getCreatedTime(), 'custom', 'F j, Y, g:i a T')),
      ],
      'agreement_label' => [
        '#type' => 'html_tag',
        '#tag' => 'dt',
        '#value' => $this->t('How the group agreed'),
      ],
      'agreement_note' => [
        '#type' => 'html_tag',
        '#tag' => 'dd',
        '#value' => Html::escape($rules->getAgreementNote()),
      ],
    ];

    $change = $rules->getChangeSummary();
    if ($change !== NULL) {
      $card['change_heading'] = [
        '#type' => 'html_tag',
        '#tag' => 'h3',
        '#value' => $this->t('What changed'),
      ];
      $card['change'] = [
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => Html::escape($change),
      ];
    }
    // The "@" placeholder escapes the group's name, so it stays plain text.
    $card['lead_in'] = [
      '#type' => 'html_tag',
      '#tag' => 'p',
      '#value' => $this->t('These are the rules for taking part in @group.', ['@group' => $group->label()]),
    ];
    $card['body'] = [
      '#type' => 'processed_text',
      '#text' => $rules->getBody(),
      '#format' => 'plain_text',
    ];

    if ($this->scope->isMember($group, $account)) {
      if ($this->repository->acceptanceOf($rules, $account) === NULL) {
        $card['accept'] = $this->formBuilder()->getForm(AcceptRulesForm::class, $group, $rules);
      }
      else {
        $welcome = $this->welcomeCard($group, $account);
        if (isset($welcome['title'])) {
          // The welcome gets a card of its own. With nothing to show the
          // cache-only array is kept as it is, so no empty card is drawn and
          // its cache metadata still reaches the page.
          $welcome = [
            '#type' => 'container',
            '#attributes' => ['class' => ['card']],
            '#cache' => $welcome['#cache'],
            'title' => $welcome['title'],
            'block' => [
              '#type' => 'container',
              '#attributes' => ['class' => ['card__block']],
              'line' => $welcome['line'],
              'open' => $welcome['open'],
            ],
          ];
        }
        $build['welcome'] = $welcome;
      }
    }
    unset($card);
    return $build;
  }

  /**
   * The group's welcome discussion, offered to a member who has accepted.
   *
   * The welcome comes from the group seeds module when that module is on, and
   * is shown only when this viewer may open it. Without it the card is empty.
   * The tag for the list of nodes is always carried, so a welcome added later
   * shows without waiting.
   */
  private function welcomeCard(GroupInterface $group, AccountInterface $account): array {
    $card = ['#cache' => ['tags' => ['node_list']]];
    if (!\Drupal::hasService('localnodes_group_seeds.welcome')) {
      return $card;
    }
    $welcome = \Drupal::service('localnodes_group_seeds.welcome')->welcomeFor($group);
    if ($welcome === NULL) {
      return $card;
    }
    $access = $welcome->access('view', $account, TRUE);
    CacheableMetadata::createFromRenderArray($card)
      ->addCacheTags($welcome->getCacheTags())
      ->merge(CacheableMetadata::createFromObject($access))
      ->applyTo($card);
    if (!$access->isAllowed()) {
      return $card;
    }
    $card['title'] = [
      '#type' => 'html_tag',
      '#tag' => 'h3',
      '#value' => Html::escape((string) $welcome->label()),
      '#attributes' => ['class' => ['card__title']],
    ];
    $card['line'] = [
      '#type' => 'html_tag',
      '#tag' => 'p',
      '#value' => $this->t("Tell us what you're curious about, or just say hello."),
    ];
    $card['open'] = [
      '#type' => 'link',
      '#title' => $this->t('Open welcome discussion'),
      '#url' => $welcome->toUrl(),
      '#attributes' => ['class' => ['btn', 'btn-primary']],
    ];
    return $card;
  }

  /**
   * The name of the earlier rules the member accepted, when the latest one is.
   *
   * NULL for a member who never accepted anything here and for one whose
   * latest acceptance is of the current rules.
   */
  private function earlierAcceptance(GroupInterface $group, GroupRules $current, AccountInterface $account): ?string {
    if (!$this->scope->isMember($group, $account)) {
      return NULL;
    }
    $latest = $this->repository->latestAcceptance($group, $account);
    if ($latest === NULL || (int) $latest->getRulesId() === (int) $current->id()) {
      return NULL;
    }
    $earlier = $this->entityTypeManager()->getStorage('group_agreements_rules')->load((int) $latest->getRulesId());
    return $earlier instanceof GroupRules ? $earlier->getName() : NULL;
  }

  /**
   * A link to one of the module's routes, drawn as a stock button.
   */
  private function actionLink(TranslatableMarkup $title, string $route, GroupInterface $group): array {
    return [
      '#type' => 'link',
      '#title' => $title,
      '#url' => Url::fromRoute($route, ['group' => $group->id()]),
      '#attributes' => ['class' => ['btn', 'btn-primary']],
    ];
  }

}
