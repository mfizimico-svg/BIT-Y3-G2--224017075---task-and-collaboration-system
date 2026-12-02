<?php
declare(strict_types=1);
namespace App\Services;

final class TaskValidator {
    public const STATUSES   = ['todo', 'in_progress', 'review', 'done'];
    public const PRIORITIES = ['low', 'medium', 'high', 'urgent'];

    public static function validate(array $input): array {
        $errors = [];
        $projectId  = (int)($input['project_id'] ?? 0);
        $title      = trim((string)($input['title'] ?? ''));
        $assignedTo = (int)($input['assigned_to'] ?? 0);
        $status     = (string)($input['status'] ?? 'todo');
        $priority   = (string)($input['priority'] ?? 'medium');
        $dueDate    = trim((string)($input['due_date'] ?? ''));

        if ($projectId <= 0) {
            $errors['project_id'] = 'Please select a valid project.';
        }

        if ($title === '' || mb_strlen($title) < 3 || mb_strlen($title) > 180) {
            $errors['title'] = 'Task title must be between 3 and 180 characters.';
        }

        if ($assignedTo <= 0) {
            $errors['assigned_to'] = 'Please assign the task to a team member.';
        }

        if (!in_array($status, self::STATUSES, true)) {
            $errors['status'] = 'Invalid task status selected.';
        }

        if (!in_array($priority, self::PRIORITIES, true)) {
            $errors['priority'] = 'Invalid task priority selected.';
        }

        if ($dueDate === '' || !self::isValidDate($dueDate)) {
            $errors['due_date'] = 'Please provide a valid due date (YYYY-MM-DD).';
        }

        return $errors;
    }

    private static function isValidDate(string $date): bool {
        $d = \DateTimeImmutable::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }
}
