<?php
use App\Support\Auth;
use App\Support\View;

$base = View::base();
$user = Auth::user();
$totalTasks = (int)($stats['total'] ?? 0);
$doneTasks  = (int)($stats['done_count'] ?? 0);
$completionRate = $totalTasks > 0 ? (int)round(($doneTasks / $totalTasks) * 100) : 0;
?>
<section class="page-header">
    <div>
        <span class="eyebrow">Workspace Overview</span>
        <h1>Welcome back, <?= View::e($user['username']) ?></h1>
        <p class="muted">Track active projects, update task statuses in real time, and review team discussions.</p>
    </div>
    <div class="header-actions">
        <a href="<?= View::e($base) ?>/projects" class="btn btn-secondary">+ New Project</a>
        <a href="<?= View::e($base) ?>/tasks" class="btn btn-primary">+ New Task</a>
    </div>
</section>

<section class="kpi-grid">
    <article class="kpi-card">
        <div class="kpi-label">Active Projects</div>
        <div class="kpi-value" id="statProjects"><?= (int)$projectCount ?></div>
        <div class="kpi-sub">Across <?= (int)$teamCount ?> team members</div>
    </article>
    <article class="kpi-card">
        <div class="kpi-label">Total Tasks</div>
        <div class="kpi-value" id="statTotalTasks"><?= $totalTasks ?></div>
        <div class="kpi-sub"><?= (int)($stats['in_progress_count'] ?? 0) ?> in progress</div>
    </article>
    <article class="kpi-card">
        <div class="kpi-label">Completion Rate</div>
        <div class="kpi-value text-teal" id="statCompletion"><?= $completionRate ?>%</div>
        <div class="progress-track"><div class="progress-fill" style="width: <?= $completionRate ?>%"></div></div>
    </article>
    <article class="kpi-card">
        <div class="kpi-label">Overdue Tasks</div>
        <div class="kpi-value <?= ((int)($stats['overdue_count'] ?? 0) > 0) ? 'text-danger' : 'text-success' ?>" id="statOverdue">
            <?= (int)($stats['overdue_count'] ?? 0) ?>
        </div>
        <div class="kpi-sub"><?= (int)($stats['review_count'] ?? 0) ?> awaiting review</div>
    </article>
</section>

<section class="card live-search-card">
    <div class="card-header">
        <div>
            <h2>Live Workspace Search</h2>
            <p class="muted small">Instant AJAX search across projects and tasks via <code>/api/search</code></p>
        </div>
        <span class="badge badge-info">JSON API</span>
    </div>
    <div class="search-toolbar">
        <input type="search" id="liveSearchInput" class="search-input" placeholder="Search projects, tasks, or assignees..." autocomplete="off">
        <select id="liveStatusFilter" class="filter-select" aria-label="Filter by status">
            <option value="">All Statuses</option>
            <option value="todo">To Do</option>
            <option value="in_progress">In Progress</option>
            <option value="review">In Review</option>
            <option value="done">Done</option>
        </select>
        <select id="livePriorityFilter" class="filter-select" aria-label="Filter by priority">
            <option value="">All Priorities</option>
            <option value="urgent">Urgent</option>
            <option value="high">High</option>
            <option value="medium">Medium</option>
            <option value="low">Low</option>
        </select>
    </div>
    <div id="liveSearchResults" class="live-results-grid" hidden></div>
</section>

<div class="dashboard-grid">
    <section class="card">
        <div class="card-header">
            <h2>My Assigned Tasks (<?= count($myTasks) ?>)</h2>
            <a href="<?= View::e($base) ?>/tasks" class="link-subtle">View all &rarr;</a>
        </div>
        <?php if (empty($myTasks)): ?>
            <p class="empty-state">You have no tasks assigned right now. Pick one up from the Tasks board!</p>
        <?php else: ?>
            <div class="task-list">
                <?php foreach (array_slice($myTasks, 0, 6) as $task): ?>
                    <div class="task-row" data-task-id="<?= (int)$task['task_id'] ?>">
                        <div class="task-row-main">
                            <a href="<?= View::e($base) ?>/tasks/show?id=<?= (int)$task['task_id'] ?>" class="task-title-link">
                                <?= View::e($task['title']) ?>
                            </a>
                            <div class="task-meta">
                                <span><?= View::e($task['project_title']) ?></span>
                                <span>&bull;</span>
                                <span>Due <?= View::e($task['due_date']) ?></span>
                            </div>
                        </div>
                        <div class="task-row-controls">
                            <span class="badge priority-<?= View::e($task['priority']) ?>"><?= View::e(ucfirst($task['priority'])) ?></span>
                            <select class="status-select js-status-switch" data-task-id="<?= (int)$task['task_id'] ?>" aria-label="Task status">
                                <option value="todo" <?= $task['status'] === 'todo' ? 'selected' : '' ?>>To Do</option>
                                <option value="in_progress" <?= $task['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="review" <?= $task['status'] === 'review' ? 'selected' : '' ?>>Review</option>
                                <option value="done" <?= $task['status'] === 'done' ? 'selected' : '' ?>>Done</option>
                            </select>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>Recent Team Comments</h2>
            <span class="badge badge-neutral"><?= count($recentComments) ?> recent</span>
        </div>
        <?php if (empty($recentComments)): ?>
            <p class="empty-state">No comments posted yet.</p>
        <?php else: ?>
            <div class="activity-list">
                <?php foreach ($recentComments as $c): ?>
                    <article class="activity-item">
                        <div class="activity-head">
                            <strong><?= View::e($c['username']) ?></strong>
                            <span class="muted small">on <a href="<?= View::e($base) ?>/tasks/show?id=<?= (int)$c['task_id'] ?>"><?= View::e($c['task_title']) ?></a></span>
                        </div>
                        <p class="activity-body"><?= View::e($c['body']) ?></p>
                        <time class="muted tiny"><?= View::e($c['created_at']) ?></time>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<section class="card">
    <div class="card-header">
        <h2>Project Progress</h2>
        <a href="<?= View::e($base) ?>/projects" class="link-subtle">Manage projects &rarr;</a>
    </div>
    <div class="project-cards-grid">
        <?php foreach ($projects as $p):
            $pTotal = (int)$p['total_tasks'];
            $pDone  = (int)$p['done_tasks'];
            $pct    = $pTotal > 0 ? (int)round(($pDone / $pTotal) * 100) : 0;
        ?>
            <article class="project-mini-card">
                <div class="project-mini-top">
                    <h3><a href="<?= View::e($base) ?>/projects/show?id=<?= (int)$p['project_id'] ?>"><?= View::e($p['title']) ?></a></h3>
                    <span class="badge badge-neutral">Due <?= View::e($p['deadline']) ?></span>
                </div>
                <p class="muted small clamp-2"><?= View::e($p['description']) ?></p>
                <div class="progress-meta">
                    <span>Owner: <strong><?= View::e($p['owner_name']) ?></strong></span>
                    <span><?= $pDone ?>/<?= $pTotal ?> done (<?= $pct ?>%)</span>
                </div>
                <div class="progress-track"><div class="progress-fill" style="width: <?= $pct ?>%"></div></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
