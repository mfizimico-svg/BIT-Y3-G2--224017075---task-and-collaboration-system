<?php
use App\Services\Csrf;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

$base   = View::base();
$old    = Flash::old();
$errors = $errors ?? [];
$isEdit = !empty($editing);

$formProjectId  = (int)($old['project_id'] ?? ($editing['project_id'] ?? ($filters['project_id'] ?? 0)));
$formTitle      = $old['title'] ?? ($editing['title'] ?? '');
$formDesc       = $old['description'] ?? ($editing['description'] ?? '');
$formAssignedTo = (int)($old['assigned_to'] ?? ($editing['assigned_to'] ?? Auth::id()));
$formStatus     = $old['status'] ?? ($editing['status'] ?? 'todo');
$formPriority   = $old['priority'] ?? ($editing['priority'] ?? 'medium');
$formDueDate    = $old['due_date'] ?? ($editing['due_date'] ?? date('Y-m-d', strtotime('+7 days')));
?>
<section class="page-header">
    <div>
        <span class="eyebrow">Execution Board</span>
        <h1>Tasks</h1>
        <p class="muted">Create, assign, filter, and update task statuses across all team projects.</p>
    </div>
</section>

<div class="split-layout">
    <section class="card form-card">
        <div class="card-header">
            <h2><?= $isEdit ? 'Edit Task' : 'Create New Task' ?></h2>
            <?php if ($isEdit): ?>
                <a href="<?= View::e($base) ?>/tasks" class="btn btn-ghost btn-sm">Cancel Edit</a>
            <?php endif; ?>
        </div>

        <form action="<?= View::e($base) ?>/tasks/save" method="post" class="stack-form" data-validate-form novalidate>
            <?= Csrf::field() ?>
            <input type="hidden" name="return_to" value="/tasks">
            <?php if ($isEdit): ?>
                <input type="hidden" name="task_id" value="<?= (int)$editing['task_id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="project_id">Project</label>
                <select id="project_id" name="project_id" required>
                    <option value="">-- Select Project --</option>
                    <?php foreach ($projects as $p): ?>
                        <option value="<?= (int)$p['project_id'] ?>" <?= $formProjectId === (int)$p['project_id'] ? 'selected' : '' ?>>
                            <?= View::e($p['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['project_id'])): ?>
                    <small class="field-error"><?= View::e($errors['project_id']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="title">Task Title</label>
                <input type="text" id="title" name="title" value="<?= View::e($formTitle) ?>" minlength="3" maxlength="180" placeholder="e.g. Build responsive task card" required>
                <?php if (!empty($errors['title'])): ?>
                    <small class="field-error"><?= View::e($errors['title']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" placeholder="Optional task details or acceptance criteria..."><?= View::e($formDesc) ?></textarea>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="assigned_to">Assigned To</label>
                    <select id="assigned_to" name="assigned_to" required>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= (int)$u['user_id'] ?>" <?= $formAssignedTo === (int)$u['user_id'] ? 'selected' : '' ?>>
                                <?= View::e($u['username']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="due_date">Due Date</label>
                    <input type="date" id="due_date" name="due_date" value="<?= View::e($formDueDate) ?>" required>
                    <?php if (!empty($errors['due_date'])): ?>
                        <small class="field-error"><?= View::e($errors['due_date']) ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="todo" <?= $formStatus === 'todo' ? 'selected' : '' ?>>To Do</option>
                        <option value="in_progress" <?= $formStatus === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="review" <?= $formStatus === 'review' ? 'selected' : '' ?>>Review</option>
                        <option value="done" <?= $formStatus === 'done' ? 'selected' : '' ?>>Done</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority" required>
                        <option value="low" <?= $formPriority === 'low' ? 'selected' : '' ?>>Low</option>
                        <option value="medium" <?= $formPriority === 'medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="high" <?= $formPriority === 'high' ? 'selected' : '' ?>>High</option>
                        <option value="urgent" <?= $formPriority === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <?= $isEdit ? 'Save Task Changes' : 'Create Task' ?>
            </button>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>Task List (<?= count($tasks) ?>)</h2>
        </div>

        <form action="<?= View::e($base) ?>/tasks" method="get" class="filter-bar">
            <input type="search" name="q" value="<?= View::e($filters['q'] ?? '') ?>" placeholder="Search tasks..." aria-label="Search tasks">
            <select name="status" aria-label="Filter status">
                <option value="">All Statuses</option>
                <option value="todo" <?= ($filters['status'] ?? '') === 'todo' ? 'selected' : '' ?>>To Do</option>
                <option value="in_progress" <?= ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="review" <?= ($filters['status'] ?? '') === 'review' ? 'selected' : '' ?>>Review</option>
                <option value="done" <?= ($filters['status'] ?? '') === 'done' ? 'selected' : '' ?>>Done</option>
            </select>
            <select name="priority" aria-label="Filter priority">
                <option value="">All Priorities</option>
                <option value="urgent" <?= ($filters['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                <option value="high" <?= ($filters['priority'] ?? '') === 'high' ? 'selected' : '' ?>>High</option>
                <option value="medium" <?= ($filters['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option>
                <option value="low" <?= ($filters['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Low</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Apply</button>
            <a href="<?= View::e($base) ?>/tasks" class="btn btn-ghost btn-sm">Reset</a>
        </form>

        <?php if (empty($tasks)): ?>
            <p class="empty-state">No tasks match your filters.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Assignee</th>
                            <th>Priority</th>
                            <th>Status (Live)</th>
                            <th>Due</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $t): ?>
                        <tr>
                            <td>
                                <a href="<?= View::e($base) ?>/tasks/show?id=<?= (int)$t['task_id'] ?>" class="table-title-link">
                                    <?= View::e($t['title']) ?>
                                </a>
                                <div class="muted small">
                                    <?= View::e($t['project_title']) ?> &bull; <?= (int)$t['comment_count'] ?> comments
                                </div>
                            </td>
                            <td><span class="badge badge-neutral"><?= View::e($t['assignee_name']) ?></span></td>
                            <td><span class="badge priority-<?= View::e($t['priority']) ?>"><?= View::e(ucfirst($t['priority'])) ?></span></td>
                            <td>
                                <select class="status-select js-status-switch" data-task-id="<?= (int)$t['task_id'] ?>" aria-label="Update status">
                                    <option value="todo" <?= $t['status'] === 'todo' ? 'selected' : '' ?>>To Do</option>
                                    <option value="in_progress" <?= $t['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                    <option value="review" <?= $t['status'] === 'review' ? 'selected' : '' ?>>Review</option>
                                    <option value="done" <?= $t['status'] === 'done' ? 'selected' : '' ?>>Done</option>
                                </select>
                            </td>
                            <td><?= View::e($t['due_date']) ?></td>
                            <td class="text-right actions-cell">
                                <a href="<?= View::e($base) ?>/tasks/show?id=<?= (int)$t['task_id'] ?>" class="btn btn-ghost btn-xs">Open</a>
                                <a href="<?= View::e($base) ?>/tasks?edit=<?= (int)$t['task_id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                <form action="<?= View::e($base) ?>/tasks/delete" method="post" class="inline-form" data-confirm="Delete this task and its comments?">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="task_id" value="<?= (int)$t['task_id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
