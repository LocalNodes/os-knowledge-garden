<?php

declare(strict_types=1);

namespace Drupal\localnodes_app\Controller;

use Drupal\localnodes_app\Conflict;
use Drupal\localnodes_app\InvalidInput;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * How every controller behind /api/app/v1 answers.
 *
 * 401 for someone signed in only, 404 not there or not theirs to know about, 409 the site
 * no longer allows it, 422 something sent can't be used.
 * frontend/shared/src/errors.ts turns these into words for people.
 */
trait AnswersApps {

  /**
   * A word from the address, or NULL when it is missing or empty.
   */
  private function given(Request $request, string $name): ?string {
    $value = $request->query->all()[$name] ?? '';
    if (!is_string($value)) {
      throw new InvalidInput($name, 'This has to be text.');
    }
    return $value === '' ? NULL : $value;
  }

  /**
   * Answers someone who is signed in.
   */
  private function signedIn(callable $answer, int $status = 200): JsonResponse {
    return $this->currentUser()->isAnonymous() ? $this->json(['error' => 'signed-out'], 401) : $this->anyone($answer, $status);
  }

  /**
   * Answers a visitor too, with what the site itself shows visitors.
   *
   * Only for reading, and only where each item is checked for the person.
   */
  private function anyone(callable $answer, int $status = 200): JsonResponse {
    try {
      $data = $answer();
    }
    catch (Conflict) {
      return $this->json(['error' => 'conflict'], 409);
    }
    catch (InvalidInput $invalid) {
      return $this->json(['error' => 'invalid', 'field' => $invalid->field, 'message' => $invalid->getMessage()], 422);
    }
    return $data === NULL ? $this->json(['error' => 'not-found'], 404) : $this->json($data, $status);
  }

  private function json(array $data, int $status = 200): JsonResponse {
    return new JsonResponse($data, $status, ['Cache-Control' => 'private, no-store']);
  }

}
