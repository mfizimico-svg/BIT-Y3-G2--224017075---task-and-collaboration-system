<?php
declare(strict_types=1);
namespace App\Services;

final class ProjectValidator {
    public static function validate(array $input): array {
        $errors = [];
        $title       = trim((string)($input['title'] ?? ''));
        $description = trim((string)($input['description'] ?? ''));
        $ownerId     = (int)($input['owner_id'] ?? 0);
        $deadline    = trim((string)($input['deadline'] ?? ''));

        if ($title === '' || mb_strlen($title) < 3 || mb_strlen($title) > 150) {
            $errors['title'] = 'Project title must be between 3 and 150 characters.';
        }

        if ($description === '' || mb_strlen($description) < 10) {
            $errors['description'] = 'Description must be at least 10 characters.';
        }

        if ($ownerId <= 0) {
            $errors['owner_id'] = 'Please select a valid project owner.';
        }

        if ($deadline === '' || !self::isValidDate($deadline)) {
            $errors['deadline'] = 'Please provide a valid deadline (YYYY-MM-DD).';
        }

        return $errors;
    }

    private static function isValidDate(string $date): bool {
        $d = \DateTimeImmutable::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }
}
