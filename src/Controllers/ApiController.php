<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Services\Csrf;
use App\Services\TaskValidator;
use App\Support\Auth;

final class ApiController {
    private function json(array $payload, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public function search(): void {
        if (!Auth::check()) {
            $this->json(['ok' => false, 'error' => 'Unauthorized'], 401);
        }

        $q        = trim((string)($_GET['q'] ?? ''));
        $status   = trim((string)($_GET['status'] ?? ''));
        $priority = trim((string)($_GET['priority'] ?? ''));

        $projects = Project::all($q);
        $tasks    = Task::all([
            'q'        => $q,
            'status'   => $status,
            'priority' => $priority,
        ]);

        $this->json([
            'ok'       => true,
            'query'    => $q,
            'projects' => array_slice($projects, 0, 8),
            'tasks'    => array_slice($tasks, 0, 20),
        ]);
    }

    public function updateTaskStatus(): void {
        if (!Auth::check()) {
            $this->json(['ok' => false, 'error' => 'Unauthorized'], 401);
        }

        if (!Csrf::verifyJsonPost()) {
            $this->json(['ok' => false, 'error' => 'Invalid CSRF token'], 403);
        }

        $raw  = file_get_contents('php://input');
        $body = json_decode($raw ?: '[]', true);
        if (!is_array($body)) {
            $body = $_POST;
        }

        $taskId = (int)($body['task_id'] ?? 0);
        $status = (string)($body['status'] ?? '');

        if ($taskId <= 0 || !in_array($status, TaskValidator::STATUSES, true)) {
            $this->json(['ok' => false, 'error' => 'Invalid task_id or status'], 422);
        }

        $task = Task::findById($taskId);
        if (!$task) {
            $this->json(['ok' => false, 'error' => 'Task not found'], 404);
        }

        Task::updateStatus($taskId, $status);

        $this->json([
            'ok'      => true,
            'task_id' => $taskId,
            'status'  => $status,
            'stats'   => Task::stats(),
        ]);
    }

    public function stats(): void {
        if (!Auth::check()) {
            $this->json(['ok' => false, 'error' => 'Unauthorized'], 401);
        }

        $this->json([
            'ok'       => true,
            'projects' => Project::countAll(),
            'tasks'    => Task::stats(),
        ]);
    }
}
