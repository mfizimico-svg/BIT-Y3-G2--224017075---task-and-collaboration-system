<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Comment;
use App\Models\Task;
use App\Services\CommentValidator;
use App\Services\Csrf;
use App\Support\Auth;
use App\Support\Flash;

final class CommentController {
    public function store(): void {
        Auth::requireLogin();
        Csrf::verifyPost();

        $taskId = (int)($_POST['task_id'] ?? 0);
        $body   = trim((string)($_POST['body'] ?? ''));

        $task = Task::findById($taskId);
        if (!$task) {
            Flash::set('error', 'Target task was not found.');
            header('Location: ' . Auth::BASE . '/tasks', true, 303);
            exit;
        }

        $errors = CommentValidator::validate([
            'task_id' => $taskId,
            'body'    => $body,
        ]);

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            Flash::set('error', 'Please enter a valid comment.');
            header('Location: ' . Auth::BASE . '/tasks/show?id=' . $taskId, true, 303);
            exit;
        }

        Comment::create($taskId, (int)Auth::id(), $body);
        Flash::clearOld();
        Flash::set('success', 'Comment posted.');
        header('Location: ' . Auth::BASE . '/tasks/show?id=' . $taskId . '#comments', true, 303);
        exit;
    }

    public function delete(): void {
        Auth::requireLogin();
        Csrf::verifyPost();

        $commentId = (int)($_POST['comment_id'] ?? 0);
        $comment   = Comment::findById($commentId);

        if (!$comment) {
            Flash::set('error', 'Comment not found.');
            header('Location: ' . Auth::BASE . '/tasks', true, 303);
            exit;
        }

        if (!Auth::isAdmin() && (int)$comment['user_id'] !== Auth::id()) {
            Flash::set('error', 'You can only delete your own comments.');
            header('Location: ' . Auth::BASE . '/tasks/show?id=' . (int)$comment['task_id'], true, 303);
            exit;
        }

        Comment::delete($commentId);
        Flash::set('success', 'Comment removed.');
        header('Location: ' . Auth::BASE . '/tasks/show?id=' . (int)$comment['task_id'] . '#comments', true, 303);
        exit;
    }
}
