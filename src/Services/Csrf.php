<?php
declare(strict_types=1);
namespace App\Services;

use App\Support\Auth;
use App\Support\Flash;

final class Csrf {
    private static function boot(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function token(): string {
        self::boot();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validate(?string $token): bool {
        self::boot();
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function field(): string {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function verifyPost(): void {
        $submitted = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!self::validate($submitted)) {
            http_response_code(403);
            Flash::set('error', 'Security check failed (invalid or expired CSRF token). Please try again.');
            $referer = $_SERVER['HTTP_REFERER'] ?? Auth::BASE . '/';
            header('Location: ' . $referer, true, 303);
            exit;
        }
    }

    public static function verifyJsonPost(): bool {
        $submitted = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null;
        return self::validate($submitted);
    }
}
