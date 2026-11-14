<?php

namespace Drupal\mahlzeit_consultation\Service;

use Drupal\Core\Database\Connection;

/**
 * Stores and reads Kinder Kurs trial lesson requests.
 */
final class KinderKursService {

  /**
   * Constructs the service.
   */
  public function __construct(
    private readonly Connection $database,
  ) {
  }

  /**
   * Stores a submitted Kinder Kurs request.
   *
   * @param array<string, mixed> $values
   *   The form values, grouped by form section.
   *
   * @return int
   *   The new request ID.
   */
  public function saveRequest(array $values): int {
    $personal = $values['personal_information'] ?? [];
    $student = $values['student_information'] ?? [];
    $availability = $values['availability'] ?? [];
    $additional = $values['additional_information'] ?? [];
    $now = time();

    return (int) $this->database->insert('mahlzeit_kinder_kurs_request')
      ->fields([
        'contact_role' => trim((string) ($personal['contact_role'] ?? '')),
        'name' => trim((string) ($personal['name'] ?? '')),
        'email' => trim((string) ($personal['email'] ?? '')),
        'country' => trim((string) ($personal['country'] ?? '')),
        'city' => trim((string) ($personal['city'] ?? '')),
        'phone_country_code' => trim((string) ($personal['phone']['country_code'] ?? '')),
        'phone' => trim((string) ($personal['phone']['number'] ?? '')),
        'timezone' => trim((string) ($personal['timezone'] ?? '')),
        'student_age_group' => trim((string) ($student['age_group'] ?? '')),
        'student_age' => (int) ($student['age'] ?? 0),
        'lesson_duration' => '30 minutes',
        'student_gender' => trim((string) ($student['gender'] ?? '')),
        'native_language' => trim((string) ($student['native_language'] ?? '')),
        'learning_language' => trim((string) ($student['learning_language'] ?? '')),
        'language_level' => trim((string) ($student['language_level'] ?? '')),
        'availability' => json_encode($availability, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        'heard_from' => trim((string) ($additional['heard_from'] ?? '')),
        'more_information' => trim((string) ($additional['more_information'] ?? '')),
        'consent' => !empty($additional['consent']) ? 1 : 0,
        'status' => 'new',
        'created' => $now,
        'changed' => $now,
      ])
      ->execute();
  }

  /**
   * Returns the newest Kinder Kurs requests.
   *
   * @return array<int, array<string, mixed>>
   *   Request rows prepared for the admin table.
   */
  public function getRequests(int $limit = 100): array {
    $rows = $this->database->select('mahlzeit_kinder_kurs_request', 'request')
      ->fields('request')
      ->orderBy('created', 'DESC')
      ->range(0, $limit)
      ->execute()
      ->fetchAll();

    return array_map(static function (object $row): array {
      $availability = json_decode((string) ($row->availability ?? ''), TRUE);
      $availability_summary = [];
      if (is_array($availability)) {
        foreach ($availability as $period => $choices) {
          if (!is_array($choices)) {
            continue;
          }
          $selected = array_filter($choices);
          if ($selected) {
            $availability_summary[] = ucfirst(str_replace('_', ' ', (string) $period)) . ': ' . implode(', ', array_map(static fn(string $choice): string => ucfirst($choice), array_values($selected)));
          }
        }
      }
      return [
        'id' => (int) $row->id,
        'contact_role' => (string) $row->contact_role,
        'name' => (string) $row->name,
        'email' => (string) $row->email,
        'country' => (string) $row->country,
        'city' => (string) $row->city,
        'phone' => (string) $row->phone,
        'timezone' => (string) $row->timezone,
        'student_age_group' => (string) $row->student_age_group,
        'student_age' => (int) $row->student_age,
        'lesson_duration' => (string) $row->lesson_duration,
        'student_gender' => (string) $row->student_gender,
        'native_language' => (string) $row->native_language,
        'learning_language' => (string) $row->learning_language,
        'language_level' => (string) $row->language_level,
        'availability' => is_array($availability) ? $availability : [],
        'availability_summary' => implode(' · ', $availability_summary),
        'heard_from' => (string) ($row->heard_from ?? ''),
        'more_information' => (string) ($row->more_information ?? ''),
        'status' => (string) $row->status,
        'created' => (int) $row->created,
        'changed' => (int) $row->changed,
      ];
    }, $rows);
  }

}
