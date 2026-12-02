<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class Comment {
    public static function forTask(int $taskId): array {
        $stmt = Database::pdo()->prepare(
            'SELECT c.comment_id, c.task_id, c.user_id, c.body, c.created_at,
                    u.username, u.role
             FROM comments c
             INNER JOIN users u ON u.user_id = c.user_id
             WHERE c.task_id = ?
             ORDER BY c.created_at ASC, c.comment_id ASC'
        );
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }

    public static function recent(int $limit = 10): array {
        $stmt = Database::pdo()->prepare(
            'SELECT c.comment_id, c.task_id, c.user_id, c.body, c.created_at,
                    u.username, t.title AS task_title, p.title AS project_title
             FROM comments c
             INNER JOIN users u ON u.user_id = c.user_id
             INNER JOIN tasks t ON t.task_id = c.task_id
             INNER JOIN projects p ON p.project_id = t.project_id
             ORDER BY c.created_at DESC, c.comment_id DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function findById(int $commentId): ?array {
        $stmt = Database::pdo()->prepare(
            'SELECT comment_id, task_id, user_id, body, created_at FROM comments WHERE comment_id = ? LIMIT 1'
        );
        $stmt->execute([$commentId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(int $taskId, int $userId, string $body): int {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO comments (task_id, user_id, body) VALUES (?, ?, ?)'
        );
        $stmt->execute([$taskId, $userId, $body]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function delete(int $commentId): void {
        $stmt = Database::pdo()->prepare('DELETE FROM comments WHERE comment_id = ?');
        $stmt->execute([$commentId]);
    }
}
