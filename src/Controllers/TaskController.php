<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Services\Csrf;
use App\Services\TaskValidator;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

final class TaskController {
    public function index(): void {
        Auth::requireLogin();

        $filters = [
            'q'          => trim((string)($_GET['q'] ?? '')),
            'status'     => trim((string)($_GET['status'] ?? '')),
            'priority'   => trim((string)($_GET['priority'] ?? '')),
            'project_id' => isset($_GET['project_id']) ? (int)$_GET['project_id'] : 0,
        ];
        $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;

        $tasks    = Task::all($filters);
        $projects = Project::all();
        $users    = User::all();
        $editing  = $editId > 0 ? Task::findById($editId) : null;

        View::render('tasks/index', [
            'pageTitle' => 'Tasks — TaskFlow',
            'tasks'     => $tasks,
            'projects'  => $projects,
            'users'     => $users,
            'editing'   => $editing,
            'filters'   => $filters,
            'errors'    => Flash::errors(),
        ]);
    }

    public function show(): void {
        Auth::requireLogin();

        $taskId = (int)($_GET['id'] ?? 0);
        $task   = Task::findById($taskId);

        if (!$task) {
            Flash::set('error', 'Task not found.');
            header('Location: ' . Auth::BASE . '/tasks', true, 303);
            exit;
        }

        $comments = Comment::forTask($taskId);

        View::render('tasks/show', [
            'pageTitle' => $task['title'] . ' — TaskFlow',
            'task'      => $task,
            'comments'  => $comments,
            'errors'    => Flash::errors(),
        ]);
    }

    public function save(): void {
        Auth::requireLogin();
        Csrf::verifyPost();

        $taskId      = (int)($_POST['task_id'] ?? 0);
        $projectId   = (int)($_POST['project_id'] ?? 0);
        $title       = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $assignedTo  = (int)($_POST['assigned_to'] ?? 0);
        $status      = (string)($_POST['status'] ?? 'todo');
        $priority    = (string)($_POST['priority'] ?? 'medium');
        $dueDate     = trim((string)($_POST['due_date'] ?? ''));
        $returnTo    = (string)($_POST['return_to'] ?? '/tasks');

        $errors = TaskValidator::validate([
            'project_id'  => $projectId,
            'title'       => $title,
            'assigned_to' => $assignedTo,
            'status'      => $status,
            'priority'    => $priority,
            'due_date'    => $dueDate,
        ]);

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            Flash::set('error', 'Please fix the validation errors in the task form.');
            $redirect = $taskId > 0 ? '/tasks?edit=' . $taskId : $returnTo;
            header('Location: ' . Auth::BASE . $redirect, true, 303);
            exit;
        }

        if ($taskId > 0) {
            $existing = Task::findById($taskId);
            if (!$existing) {
                Flash::set('error', 'Task not found.');
                header('Location: ' . Auth::BASE . '/tasks', true, 303);
                exit;
            }
            Task::update($taskId, $projectId, $title, $description, $assignedTo, $status, $priority, $dueDate);
            Flash::clearOld();
            Flash::set('success', 'Task updated successfully.');
        } else {
            $newId = Task::create($projectId, $title, $description, $assignedTo, $status, $priority, $dueDate);
            Flash::clearOld();
            Flash::set('success', 'Task "' . $title . '" created and assigned.');
            if ($returnTo === '/tasks') {
                header('Location: ' . Auth::BASE . '/tasks/show?id=' . $newId, true, 303);
                exit;
            }
        }

        header('Location: ' . Auth::BASE . $returnTo, true, 303);
        exit;
    }

    public function delete(): void {
        Auth::requireLogin();
        Csrf::verifyPost();

        $taskId   = (int)($_POST['task_id'] ?? 0);
        $existing = Task::findById($taskId);

        if (!$existing) {
            Flash::set('error', 'Task not found.');
            header('Location: ' . Auth::BASE . '/tasks', true, 303);
            exit;
        }

        if (!Auth::isManagerOrAdmin()
            && (int)$existing['project_owner_id'] !== Auth::id()
            && (int)$existing['assigned_to'] !== Auth::id()
        ) {
            Flash::set('error', 'You do not have permission to delete this task.');
            header('Location: ' . Auth::BASE . '/tasks', true, 303);
            exit;
        }

        Task::delete($taskId);
        Flash::set('success', 'Task deleted successfully.');
        header('Location: ' . Auth::BASE . '/tasks', true, 303);
        exit;
    }
}
