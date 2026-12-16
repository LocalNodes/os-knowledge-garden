<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Controller;

use Drupal\Component\Render\MarkupInterface;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Link;
use Drupal\Core\Routing\RouteProviderInterface;
use Drupal\Core\State\StateInterface;
use Drupal\Core\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

/**
 * The newsletter help page at /guide/newsletter (22.2-27, newsletter D11).
 *
 * The words are in the template. This controller owns the one link: "people
 * list" links the people list only when its page exists and the signed-in
 * person may open it; otherwise the same words print as plain text, as on
 * /guide. /guide itself does not link here (P6): the send form does.
 */
final class NewsletterGuideController extends ControllerBase {

  /**
   * The people list's view display.
   */
  private const PEOPLE_DISPLAY = 'user_admin_people.page_1';

  public function __construct(
    protected RouteProviderInterface $routeProvider,
    StateInterface $state,
  ) {
    $this->stateService = $state;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('router.route_provider'),
      $container->get('state'),
    );
  }

  /**
   * Renders the help page.
   */
  public function page(): array {
    return [
      '#theme' => 'localnodes_newsletter_guide',
      '#people_link' => $this->linkOrText($this->t('people list'), $this->peopleListUrl()),
      '#attached' => ['library' => ['localnodes_platform/guide']],
      '#cache' => [
        // The link depends on who is looking.
        'contexts' => ['user.permissions'],
      ],
    ];
  }

  /**
   * The people list, or NULL when it is missing or this person may not open it.
   *
   * The people view takes over core's /admin/people route when it is built,
   * and Views records the route its display ended up on; that name is used,
   * with the view's own route name as the fallback, as Views itself does.
   */
  protected function peopleListUrl(): ?Url {
    $names = $this->stateService->get('views.view_route_names', []);
    $route_name = $names[self::PEOPLE_DISPLAY] ?? 'view.' . self::PEOPLE_DISPLAY;
    try {
      $this->routeProvider->getRouteByName($route_name);
    }
    catch (RouteNotFoundException) {
      return NULL;
    }
    $url = Url::fromRoute($route_name);
    return $url->access() ? $url : NULL;
  }

  /**
   * A link when there is an address, the same words as plain text when not.
   *
   * The link is markup, not a render array, because the template prints it
   * inside a {% trans %} sentence.
   */
  protected function linkOrText(MarkupInterface $text, ?Url $url): MarkupInterface {
    return $url === NULL ? $text : Link::fromTextAndUrl($text, $url)->toString();
  }

}
