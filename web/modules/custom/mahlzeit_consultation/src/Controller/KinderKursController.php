<?php

namespace Drupal\mahlzeit_consultation\Controller;

use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Form\FormBuilderInterface;
use Drupal\mahlzeit_consultation\Form\KinderKursForm;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides the public Kinder Kurs request page.
 */
final class KinderKursController implements ContainerInjectionInterface {

  /**
   * Constructs a KinderKursController.
   */
  public function __construct(
    private readonly FormBuilderInterface $formBuilder,
  ) {
  }

  /**
   * Renders the Kinder Kurs trial lesson form.
   */
  public function form(): array {
    return [
      '#theme' => 'mahlzeit_kinder_kurs_page',
      '#form' => $this->formBuilder->getForm(KinderKursForm::class),
      '#cache' => ['max-age' => 0],
    ];
  }

  /**
   * Creates the controller from the service container.
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('form_builder'));
  }

}
