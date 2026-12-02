<?php
declare(strict_types=1);
namespace App\Services;

final class AuthValidator {
    public static function validateRegistration(array $input): array {
        $errors = [];
        $username = trim((string)($input['username'] ?? ''));
        $email    = trim((string)($input['email'] ?? ''));
        $password = (string)($input['password'] ?? '');
        $confirm  = (string)($input['password_confirm'] ?? '');

        if ($username === '' || strlen($username) < 3 || strlen($username) > 50) {
            $errors['username'] = 'Username must be between 3 and 50 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_.-]+$/', $username)) {
            $errors['username'] = 'Username may only contain letters, numbers, underscores, dots, and hyphens.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters long.';
        }

        if ($password !== $confirm) {
            $errors['password_confirm'] = 'Password confirmation does not match.';
        }

        return $errors;
    }

    public static function validateLogin(array $input): array {
        $errors = [];
        $identifier = trim((string)($input['identifier'] ?? ''));
        $password   = (string)($input['password'] ?? '');

        if ($identifier === '') {
            $errors['identifier'] = 'Username or email is required.';
        }
        if ($password === '') {
            $errors['password'] = 'Password is required.';
        }

        return $errors;
    }

    public static function validateAdminUserSave(array $input, bool $isEdit = false): array {
        $errors = [];
        $username = trim((string)($input['username'] ?? ''));
        $email    = trim((string)($input['email'] ?? ''));
        $role     = (string)($input['role'] ?? 'member');
        $password = (string)($input['password'] ?? '');

        if ($username === '' || strlen($username) < 3 || strlen($username) > 50) {
            $errors['username'] = 'Username must be between 3 and 50 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_.-]+$/', $username)) {
            $errors['username'] = 'Username contains invalid characters.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Valid email address is required.';
        }

        if (!in_array($role, ['admin', 'manager', 'member'], true)) {
            $errors['role'] = 'Invalid role selected.';
        }

        if (!$isEdit && strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters for new users.';
        } elseif ($isEdit && $password !== '' && strlen($password) < 8) {
            $errors['password'] = 'New password must be at least 8 characters.';
        }

        return $errors;
    }
}
