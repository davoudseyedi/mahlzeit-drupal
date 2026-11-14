<?php

namespace Drupal\mahlzeit_consultation\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\mahlzeit_consultation\Service\KinderKursService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Public form for requesting a Kinder Kurs trial lesson.
 */
final class KinderKursForm extends FormBase {

  /**
   * Constructs a KinderKursForm.
   */
  public function __construct(
    private readonly KinderKursService $kinderKursService,
  ) {
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'mahlzeit_kinder_kurs_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#tree'] = TRUE;
    $form['#attributes']['class'][] = 'kinder-kurs-form';

    if ($form_state->get('submitted')) {
      return [
        '#attributes' => ['class' => ['kinder-kurs-form']],
        'confirmation' => [
          '#markup' => '<div class="consultation-success kinder-kurs-success" role="status"><span class="consultation-success__icon" aria-hidden="true">✓</span><div><h2>' . $this->t('Request received.') . '</h2><p>' . $this->t('Thanks — we will review the Kinder Kurs request and get back to you soon.') . '</p><a class="button button--secondary" href="' . \Drupal\Core\Url::fromRoute('<front>')->toString() . '">' . $this->t('Back to home') . '</a></div></div>',
        ],
      ];
    }

    $form['intro'] = [
      '#markup' => '<p class="kinder-kurs-form__intro">' . $this->t('Tell us about the learner and we will help you find the right Kinder Kurs next step.') . '</p>',
    ];

    $form['personal_information'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Personal information'),
    ];
    $form['personal_information']['name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Your full name'),
      '#maxlength' => 160,
      '#required' => TRUE,
      '#attributes' => ['autocomplete' => 'name', 'placeholder' => $this->t('Enter your full name')],
    ];
    $form['personal_information']['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Email address'),
      '#required' => TRUE,
      '#attributes' => ['autocomplete' => 'email', 'placeholder' => $this->t('Enter your email address')],
    ];
    $form['personal_information']['phone'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['kinder-kurs-phone']],
    ];
    $form['personal_information']['phone']['number'] = [
      '#type' => 'tel',
      '#title' => $this->t('Mobile phone'),
      '#required' => TRUE,
      '#attributes' => ['autocomplete' => 'tel', 'placeholder' => $this->t('Enter a valid contact number')],
    ];

    $form['student_information'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Student information'),
    ];
    $form['student_information']['age_group'] = [
      '#type' => 'radios',
      '#title' => $this->t('Student age group'),
      '#options' => [
        '3_6' => '3–6',
        '7_11' => '7–11',
        '12_17' => '12–17',
      ],
      '#required' => TRUE,
    ];
    $form['student_information']['lesson_duration'] = [
      '#markup' => '<div class="kinder-kurs-duration"><span aria-hidden="true">◷</span><div><strong>' . $this->t('Recommended lesson duration') . '</strong><small>' . $this->t('30 minutes') . '</small></div></div>',
    ];
    $form['student_information']['gender'] = [
      '#type' => 'radios',
      '#title' => $this->t('Student gender'),
      '#options' => [
        'boy' => $this->t('Boy'),
        'girl' => $this->t('Girl'),
        'prefer_not_to_say' => $this->t('Prefer not to say'),
      ],
      '#required' => TRUE,
    ];
    $form['student_information']['learning_language'] = [
      '#type' => 'select',
      '#title' => $this->t('Language the student wants to learn'),
      '#options' => [
        '' => $this->t('Choose a language'),
        'Foreign language' => $this->t('Foreign language'),
        'English' => $this->t('English'),
        'French' => $this->t('French'),
        'Spanish' => $this->t('Spanish'),
        'Italian' => $this->t('Italian'),
        'Other' => $this->t('Other'),
      ],
      '#required' => TRUE,
    ];
    $form['additional_information'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('More information'),
    ];
    $form['additional_information']['heard_from'] = [
      '#type' => 'select',
      '#title' => $this->t('How did you hear about us?'),
      '#options' => [
        '' => $this->t('Choose an option'),
        'search' => $this->t('Search engine'),
        'social' => $this->t('Social media'),
        'friend' => $this->t('Friend or family'),
        'recommendation' => $this->t('Recommendation'),
        'other' => $this->t('Other'),
      ],
    ];
    $form['additional_information']['more_information'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Anything else we should know?'),
      '#rows' => 4,
      '#attributes' => ['placeholder' => $this->t('Tell us about your goals or questions.')],
    ];
    $form['additional_information']['consent'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('I have read and agree to the terms and conditions.'),
      '#required' => TRUE,
    ];

    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Request a free trial lesson'),
      '#button_type' => 'primary',
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->kinderKursService->saveRequest($form_state->getValues());
    $form_state->set('submitted', TRUE);
    $form_state->setRebuild(TRUE);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('mahlzeit_consultation.kinder_kurs'));
  }

}
