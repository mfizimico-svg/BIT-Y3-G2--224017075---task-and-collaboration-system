<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class User {
    public static function all(): array {
        $stmt = Database::pdo()->query(
            'SELECT u.user_id, u.username, u.email, u.role, u.created_at,
                    (SELECT COUNT(*) FROM projects p WHERE p.owner_id = u.user_id) AS owned_projects,
                    (SELECT COUNT(*) FROM tasks t WHERE t.assigned_to = u.user_id) AS assigned_tasks
             FROM users u
             ORDER BY u.user_id ASC'
        );
        return $stmt->fetchAll();
    }

    public static function findById(int $userId): ?array {
        $stmt = Database::pdo()->prepare(
            'SELECT user_id, username, email, role, created_at FROM users WHERE user_id = ? LIMIT 1'
        );
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByEmailOrUsername(string $identifier): ?array {
        $stmt = Database::pdo()->prepare(
            'SELECT user_id, username, email, password_hash, role, created_at
             FROM users
             WHERE email = ? OR username = ?
             LIMIT 1'
        );
        $stmt->execute([$identifier, $identifier]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function existsDuplicate(string $username, string $email, ?int $excludeUserId = null): bool {
        if ($excludeUserId !== null) {
            $stmt = Database::pdo()->prepare(
                'SELECT 1 FROM users WHERE (username = ? OR email = ?) AND user_id <> ? LIMIT 1'
            );
            $stmt->execute([$username, $email, $excludeUserId]);
        } else {
            $stmt = Database::pdo()->prepare(
                'SELECT 1 FROM users WHERE username = ? OR email = ? LIMIT 1'
            );
            $stmt->execute([$username, $email]);
        }
        return (bool)$stmt->fetchColumn();
    }

    public static function create(string $username, string $email, string $password, string $role = 'member'): int {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = Database::pdo()->prepare(
            'INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$username, $email, $hash, $role]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $userId, string $username, string $email, string $role, ?string $newPassword = null): void {
        if ($newPassword !== null && $newPassword !== '') {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = Database::pdo()->prepare(
                'UPDATE users SET username = ?, email = ?, role = ?, password_hash = ? WHERE user_id = ?'
            );
            $stmt->execute([$username, $email, $role, $hash, $userId]);
        } else {
            $stmt = Database::pdo()->prepare(
                'UPDATE users SET username = ?, email = ?, role = ? WHERE user_id = ?'
            );
            $stmt->execute([$username, $email, $role, $userId]);
        }
    }

    public static function delete(int $userId): void {
        $stmt = Database::pdo()->prepare('DELETE FROM users WHERE user_id = ?');
        $stmt->execute([$userId]);
    }
}
