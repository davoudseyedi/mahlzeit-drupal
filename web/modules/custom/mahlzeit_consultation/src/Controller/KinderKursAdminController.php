<?php

namespace Drupal\mahlzeit_consultation\Controller;

use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\mahlzeit_consultation\Service\KinderKursService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides the Kinder Kurs request inbox.
 */
final class KinderKursAdminController implements ContainerInjectionInterface {

  /**
   * Constructs a KinderKursAdminController.
   */
  public function __construct(
    private readonly KinderKursService $kinderKursService,
  ) {
  }

  /**
   * Lists the newest Kinder Kurs requests.
   */
  public function listing(): array {
    return [
      '#theme' => 'mahlzeit_kinder_kurs_admin',
      '#requests' => $this->kinderKursService->getRequests(),
      '#cache' => ['max-age' => 0],
    ];
  }

  /**
   * Creates the controller from the service container.
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('mahlzeit_consultation.kinder_kurs'));
  }

}
