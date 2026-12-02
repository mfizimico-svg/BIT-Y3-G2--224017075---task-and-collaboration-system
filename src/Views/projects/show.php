<?php
use App\Services\Csrf;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

$base   = View::base();
$old    = Flash::old();
$errors = $errors ?? [];
$total  = (int)($project['total_tasks'] ?? 0);
$done   = (int)($project['done_tasks'] ?? 0);
$pct    = $total > 0 ? (int)round(($done / $total) * 100) : 0;
?>
<div class="breadcrumb">
    <a href="<?= View::e($base) ?>/projects">&larr; Back to Projects</a>
</div>

<section class="card project-hero">
    <div class="project-hero-top">
        <div>
            <span class="eyebrow">Project Workspace</span>
            <h1><?= View::e($project['title']) ?></h1>
            <p class="muted"><?= View::e($project['description']) ?></p>
        </div>
        <div class="project-hero-meta">
            <div class="meta-pill"><span>Owner</span><strong><?= View::e($project['owner_name']) ?></strong></div>
            <div class="meta-pill"><span>Deadline</span><strong><?= View::e($project['deadline']) ?></strong></div>
            <div class="meta-pill"><span>Progress</span><strong><?= $done ?>/<?= $total ?> (<?= $pct ?>%)</strong></div>
        </div>
    </div>
    <div class="progress-track progress-lg"><div class="progress-fill" style="width: <?= $pct ?>%"></div></div>
</section>

<div class="split-layout">
    <section class="card form-card">
        <div class="card-header">
            <h2>Add Task to Project</h2>
        </div>
        <form action="<?= View::e($base) ?>/tasks/save" method="post" class="stack-form" data-validate-form novalidate>
            <?= Csrf::field() ?>
            <input type="hidden" name="project_id" value="<?= (int)$project['project_id'] ?>">
            <input type="hidden" name="return_to" value="/projects/show?id=<?= (int)$project['project_id'] ?>">

            <div class="form-group">
                <label for="task_title">Task Title</label>
                <input type="text" id="task_title" name="title" value="<?= View::e($old['title'] ?? '') ?>" minlength="3" maxlength="180" placeholder="e.g. Implement search endpoint" required>
                <?php if (!empty($errors['title'])): ?>
                    <small class="field-error"><?= View::e($errors['title']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="task_desc">Description (Optional)</label>
                <textarea id="task_desc" name="description" rows="3" placeholder="Acceptance criteria or notes..."><?= View::e($old['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="assigned_to">Assign To</label>
                <select id="assigned_to" name="assigned_to" required>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= (int)$u['user_id'] ?>" <?= ((int)($old['assigned_to'] ?? Auth::id()) === (int)$u['user_id']) ? 'selected' : '' ?>>
                            <?= View::e($u['username']) ?> (<?= View::e(ucfirst($u['role'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="due_date">Due Date</label>
                    <input type="date" id="due_date" name="due_date" value="<?= View::e($old['due_date'] ?? $project['deadline']) ?>" required>
                </div>
            </div>

            <input type="hidden" name="status" value="todo">
            <button type="submit" class="btn btn-primary btn-block">+ Add Task</button>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>Project Tasks (<?= count($tasks) ?>)</h2>
            <a href="<?= View::e($base) ?>/tasks?project_id=<?= (int)$project['project_id'] ?>" class="link-subtle">Open in Task Board &rarr;</a>
        </div>

        <?php if (empty($tasks)): ?>
            <p class="empty-state">No tasks yet for this project. Add the first task on the left!</p>
        <?php else: ?>
            <div class="task-list">
                <?php foreach ($tasks as $t): ?>
                    <div class="task-row" data-task-id="<?= (int)$t['task_id'] ?>">
                        <div class="task-row-main">
                            <a href="<?= View::e($base) ?>/tasks/show?id=<?= (int)$t['task_id'] ?>" class="task-title-link">
                                <?= View::e($t['title']) ?>
                            </a>
                            <div class="task-meta">
                                <span>Assigned to <strong><?= View::e($t['assignee_name']) ?></strong></span>
                                <span>&bull;</span>
                                <span>Due <?= View::e($t['due_date']) ?></span>
                                <span>&bull;</span>
                                <span><?= (int)$t['comment_count'] ?> comments</span>
                            </div>
                        </div>
                        <div class="task-row-controls">
                            <span class="badge priority-<?= View::e($t['priority']) ?>"><?= View::e(ucfirst($t['priority'])) ?></span>
                            <select class="status-select js-status-switch" data-task-id="<?= (int)$t['task_id'] ?>" aria-label="Task status">
                                <option value="todo" <?= $t['status'] === 'todo' ? 'selected' : '' ?>>To Do</option>
                                <option value="in_progress" <?= $t['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="review" <?= $t['status'] === 'review' ? 'selected' : '' ?>>Review</option>
                                <option value="done" <?= $t['status'] === 'done' ? 'selected' : '' ?>>Done</option>
                            </select>
                            <a href="<?= View::e($base) ?>/tasks/show?id=<?= (int)$t['task_id'] ?>" class="btn btn-ghost btn-xs">Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
