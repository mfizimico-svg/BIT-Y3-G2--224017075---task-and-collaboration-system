<?php
declare(strict_types=1);
namespace App\Services;

final class CommentValidator {
    public static function validate(array $input): array {
        $errors = [];
        $taskId = (int)($input['task_id'] ?? 0);
        $body   = trim((string)($input['body'] ?? ''));

        if ($taskId <= 0) {
            $errors['task_id'] = 'Invalid task reference.';
        }

        if ($body === '' || mb_strlen($body) < 2 || mb_strlen($body) > 2000) {
            $errors['body'] = 'Comment must be between 2 and 2,000 characters.';
        }

        return $errors;
    }
}
