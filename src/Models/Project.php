<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class Project {
    public static function all(string $search = ''): array {
        $sql = 'SELECT p.project_id, p.title, p.description, p.owner_id, p.deadline, p.created_at,
                       u.username AS owner_name,
                       COUNT(t.task_id) AS total_tasks,
                       SUM(CASE WHEN t.status = "done" THEN 1 ELSE 0 END) AS done_tasks
                FROM projects p
                INNER JOIN users u ON u.user_id = p.owner_id
                LEFT JOIN tasks t ON t.project_id = p.project_id';

        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE p.title LIKE ? OR p.description LIKE ? OR u.username LIKE ?';
            $like = '%' . $search . '%';
            $params = [$like, $like, $like];
        }

        $sql .= ' GROUP BY p.project_id, p.title, p.description, p.owner_id, p.deadline, p.created_at, u.username
                  ORDER BY p.deadline ASC, p.project_id DESC';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findById(int $projectId): ?array {
        $stmt = Database::pdo()->prepare(
            'SELECT p.project_id, p.title, p.description, p.owner_id, p.deadline, p.created_at,
                    u.username AS owner_name, u.email AS owner_email,
                    COUNT(t.task_id) AS total_tasks,
                    SUM(CASE WHEN t.status = "done" THEN 1 ELSE 0 END) AS done_tasks
             FROM projects p
             INNER JOIN users u ON u.user_id = p.owner_id
             LEFT JOIN tasks t ON t.project_id = p.project_id
             WHERE p.project_id = ?
             GROUP BY p.project_id, p.title, p.description, p.owner_id, p.deadline, p.created_at, u.username, u.email
             LIMIT 1'
        );
        $stmt->execute([$projectId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $title, string $description, int $ownerId, string $deadline): int {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO projects (title, description, owner_id, deadline) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$title, $description, $ownerId, $deadline]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $projectId, string $title, string $description, int $ownerId, string $deadline): void {
        $stmt = Database::pdo()->prepare(
            'UPDATE projects SET title = ?, description = ?, owner_id = ?, deadline = ? WHERE project_id = ?'
        );
        $stmt->execute([$title, $description, $ownerId, $deadline, $projectId]);
    }

    public static function delete(int $projectId): void {
        $stmt = Database::pdo()->prepare('DELETE FROM projects WHERE project_id = ?');
        $stmt->execute([$projectId]);
    }

    public static function countAll(): int {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    }
}
