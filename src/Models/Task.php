<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class Task {
    public static function all(array $filters = []): array {
        $sql = 'SELECT t.task_id, t.project_id, t.title, t.description, t.assigned_to,
                       t.status, t.priority, t.due_date, t.created_at,
                       p.title AS project_title,
                       u.username AS assignee_name,
                       (SELECT COUNT(*) FROM comments c WHERE c.task_id = t.task_id) AS comment_count
                FROM tasks t
                INNER JOIN projects p ON p.project_id = t.project_id
                INNER JOIN users u ON u.user_id = t.assigned_to
                WHERE 1=1';

        $params = [];

        if (!empty($filters['q'])) {
            $sql .= ' AND (t.title LIKE ? OR t.description LIKE ? OR p.title LIKE ? OR u.username LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if (!empty($filters['status'])) {
            $sql .= ' AND t.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $sql .= ' AND t.priority = ?';
            $params[] = $filters['priority'];
        }
        if (!empty($filters['project_id'])) {
            $sql .= ' AND t.project_id = ?';
            $params[] = (int)$filters['project_id'];
        }
        if (!empty($filters['assigned_to'])) {
            $sql .= ' AND t.assigned_to = ?';
            $params[] = (int)$filters['assigned_to'];
        }

        $sql .= ' ORDER BY FIELD(t.status, "in_progress", "todo", "review", "done"),
                           FIELD(t.priority, "urgent", "high", "medium", "low"),
                           t.due_date ASC';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findById(int $taskId): ?array {
        $stmt = Database::pdo()->prepare(
            'SELECT t.task_id, t.project_id, t.title, t.description, t.assigned_to,
                    t.status, t.priority, t.due_date, t.created_at,
                    p.title AS project_title, p.owner_id AS project_owner_id,
                    u.username AS assignee_name, u.email AS assignee_email
             FROM tasks t
             INNER JOIN projects p ON p.project_id = t.project_id
             INNER JOIN users u ON u.user_id = t.assigned_to
             WHERE t.task_id = ?
             LIMIT 1'
        );
        $stmt->execute([$taskId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(
        int $projectId,
        string $title,
        string $description,
        int $assignedTo,
        string $status,
        string $priority,
        string $dueDate
    ): int {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO tasks (project_id, title, description, assigned_to, status, priority, due_date)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$projectId, $title, $description, $assignedTo, $status, $priority, $dueDate]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(
        int $taskId,
        int $projectId,
        string $title,
        string $description,
        int $assignedTo,
        string $status,
        string $priority,
        string $dueDate
    ): void {
        $stmt = Database::pdo()->prepare(
            'UPDATE tasks
             SET project_id = ?, title = ?, description = ?, assigned_to = ?,
                 status = ?, priority = ?, due_date = ?
             WHERE task_id = ?'
        );
        $stmt->execute([$projectId, $title, $description, $assignedTo, $status, $priority, $dueDate, $taskId]);
    }

    public static function updateStatus(int $taskId, string $status): void {
        $stmt = Database::pdo()->prepare('UPDATE tasks SET status = ? WHERE task_id = ?');
        $stmt->execute([$status, $taskId]);
    }

    public static function delete(int $taskId): void {
        $stmt = Database::pdo()->prepare('DELETE FROM tasks WHERE task_id = ?');
        $stmt->execute([$taskId]);
    }

    public static function stats(): array {
        $row = Database::pdo()->query(
            'SELECT COUNT(*) AS total,
                    SUM(CASE WHEN status = "todo" THEN 1 ELSE 0 END) AS todo_count,
                    SUM(CASE WHEN status = "in_progress" THEN 1 ELSE 0 END) AS in_progress_count,
                    SUM(CASE WHEN status = "review" THEN 1 ELSE 0 END) AS review_count,
                    SUM(CASE WHEN status = "done" THEN 1 ELSE 0 END) AS done_count,
                    SUM(CASE WHEN due_date < CURDATE() AND status <> "done" THEN 1 ELSE 0 END) AS overdue_count
             FROM tasks'
        )->fetch();

        return $row ?: [
            'total'             => 0,
            'todo_count'        => 0,
            'in_progress_count' => 0,
            'review_count'      => 0,
            'done_count'        => 0,
            'overdue_count'     => 0,
        ];
    }
}
