<?php
use App\Services\Csrf;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

$base   = View::base();
$old    = Flash::old();
$errors = $errors ?? [];
?>
<div class="breadcrumb">
    <a href="<?= View::e($base) ?>/tasks">&larr; Back to Tasks</a>
    <span>/</span>
    <a href="<?= View::e($base) ?>/projects/show?id=<?= (int)$task['project_id'] ?>"><?= View::e($task['project_title']) ?></a>
</div>

<section class="card task-detail-card">
    <div class="task-detail-header">
        <div>
            <span class="eyebrow">Task #<?= (int)$task['task_id'] ?></span>
            <h1><?= View::e($task['title']) ?></h1>
            <p class="task-detail-desc">
                <?= $task['description'] ? nl2br(View::e($task['description'])) : '<span class="muted">No description provided.</span>' ?>
            </p>
        </div>
        <div class="task-detail-actions">
            <a href="<?= View::e($base) ?>/tasks?edit=<?= (int)$task['task_id'] ?>" class="btn btn-secondary btn-sm">Edit Task</a>
        </div>
    </div>

    <div class="task-meta-grid">
        <div class="meta-box">
            <span class="meta-label">Project</span>
            <a href="<?= View::e($base) ?>/projects/show?id=<?= (int)$task['project_id'] ?>" class="meta-val link-primary">
                <?= View::e($task['project_title']) ?>
            </a>
        </div>
        <div class="meta-box">
            <span class="meta-label">Assignee</span>
            <strong class="meta-val"><?= View::e($task['assignee_name']) ?></strong>
        </div>
        <div class="meta-box">
            <span class="meta-label">Priority</span>
            <span class="badge priority-<?= View::e($task['priority']) ?>"><?= View::e(ucfirst($task['priority'])) ?></span>
        </div>
        <div class="meta-box">
            <span class="meta-label">Due Date</span>
            <strong class="meta-val"><?= View::e($task['due_date']) ?></strong>
        </div>
        <div class="meta-box">
            <span class="meta-label">Status (Live Update)</span>
            <select class="status-select js-status-switch" data-task-id="<?= (int)$task['task_id'] ?>" aria-label="Task status">
                <option value="todo" <?= $task['status'] === 'todo' ? 'selected' : '' ?>>To Do</option>
                <option value="in_progress" <?= $task['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="review" <?= $task['status'] === 'review' ? 'selected' : '' ?>>Review</option>
                <option value="done" <?= $task['status'] === 'done' ? 'selected' : '' ?>>Done</option>
            </select>
        </div>
    </div>
</section>

<section class="card" id="comments">
    <div class="card-header">
        <h2>Discussion &amp; Comments (<?= count($comments) ?>)</h2>
    </div>

    <?php if (empty($comments)): ?>
        <p class="empty-state">No comments yet. Start the conversation below.</p>
    <?php else: ?>
        <div class="comment-thread">
            <?php foreach ($comments as $c): ?>
                <article class="comment-item">
                    <div class="comment-avatar"><?= View::e(strtoupper(substr($c['username'], 0, 1))) ?></div>
                    <div class="comment-content">
                        <div class="comment-head">
                            <div>
                                <strong><?= View::e($c['username']) ?></strong>
                                <span class="role-badge role-<?= View::e($c['role']) ?>"><?= View::e(ucfirst($c['role'])) ?></span>
                                <time class="muted tiny"><?= View::e($c['created_at']) ?></time>
                            </div>
                            <?php if (Auth::isAdmin() || (int)$c['user_id'] === Auth::id()): ?>
                                <form action="<?= View::e($base) ?>/comments/delete" method="post" class="inline-form" data-confirm="Delete this comment?">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="comment_id" value="<?= (int)$c['comment_id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-xs text-danger">Delete</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <p class="comment-body"><?= nl2br(View::e($c['body'])) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="<?= View::e($base) ?>/comments/store" method="post" class="comment-form" data-validate-form novalidate>
        <?= Csrf::field() ?>
        <input type="hidden" name="task_id" value="<?= (int)$task['task_id'] ?>">

        <div class="form-group">
            <label for="comment_body">Add a Comment</label>
            <textarea id="comment_body" name="body" rows="3" minlength="2" maxlength="2000" placeholder="Share a status update, blocker, or review note..." required><?= View::e($old['body'] ?? '') ?></textarea>
            <?php if (!empty($errors['body'])): ?>
                <small class="field-error"><?= View::e($errors['body']) ?></small>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Post Comment</button>
    </form>
</section>
