<?php
use App\Services\Csrf;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

$base   = View::base();
$old    = Flash::old();
$errors = $errors ?? [];
$isEdit = !empty($editing);

$formTitle    = $old['title'] ?? ($editing['title'] ?? '');
$formDesc     = $old['description'] ?? ($editing['description'] ?? '');
$formOwnerId  = (int)($old['owner_id'] ?? ($editing['owner_id'] ?? Auth::id()));
$formDeadline = $old['deadline'] ?? ($editing['deadline'] ?? date('Y-m-d', strtotime('+14 days')));
?>
<section class="page-header">
    <div>
        <span class="eyebrow">Portfolio</span>
        <h1>Projects</h1>
        <p class="muted">Create team projects, assign owners, track deadlines, and monitor task completion.</p>
    </div>
</section>

<div class="split-layout">
    <section class="card form-card">
        <div class="card-header">
            <h2><?= $isEdit ? 'Edit Project' : 'Create New Project' ?></h2>
            <?php if ($isEdit): ?>
                <a href="<?= View::e($base) ?>/projects" class="btn btn-ghost btn-sm">Cancel Edit</a>
            <?php endif; ?>
        </div>

        <form action="<?= View::e($base) ?>/projects/save" method="post" class="stack-form" data-validate-form novalidate>
            <?= Csrf::field() ?>
            <?php if ($isEdit): ?>
                <input type="hidden" name="project_id" value="<?= (int)$editing['project_id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="project_title">Project Title</label>
                <input type="text" id="project_title" name="title" value="<?= View::e($formTitle) ?>" minlength="3" maxlength="150" placeholder="e.g. Mobile Attendance API" required>
                <?php if (!empty($errors['title'])): ?>
                    <small class="field-error"><?= View::e($errors['title']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="project_description">Description</label>
                <textarea id="project_description" name="description" rows="4" minlength="10" placeholder="Describe scope, goals, and key deliverables..." required><?= View::e($formDesc) ?></textarea>
                <?php if (!empty($errors['description'])): ?>
                    <small class="field-error"><?= View::e($errors['description']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="owner_id">Project Owner</label>
                    <select id="owner_id" name="owner_id" required>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= (int)$u['user_id'] ?>" <?= $formOwnerId === (int)$u['user_id'] ? 'selected' : '' ?>>
                                <?= View::e($u['username']) ?> (<?= View::e(ucfirst($u['role'])) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errors['owner_id'])): ?>
                        <small class="field-error"><?= View::e($errors['owner_id']) ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="<?= View::e($formDeadline) ?>" required>
                    <?php if (!empty($errors['deadline'])): ?>
                        <small class="field-error"><?= View::e($errors['deadline']) ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <?= $isEdit ? 'Save Project Changes' : 'Create Project' ?>
            </button>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>All Projects (<?= count($projects) ?>)</h2>
            <form action="<?= View::e($base) ?>/projects" method="get" class="inline-search-form">
                <input type="search" name="q" value="<?= View::e($search ?? '') ?>" placeholder="Filter projects..." aria-label="Filter projects">
                <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            </form>
        </div>

        <?php if (empty($projects)): ?>
            <p class="empty-state">No projects matched your criteria. Create one using the form.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Owner</th>
                            <th>Progress</th>
                            <th>Deadline</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $p):
                            $total = (int)$p['total_tasks'];
                            $done  = (int)$p['done_tasks'];
                            $pct   = $total > 0 ? (int)round(($done / $total) * 100) : 0;
                            $canManage = Auth::isManagerOrAdmin() || (int)$p['owner_id'] === Auth::id();
                        ?>
                        <tr>
                            <td>
                                <a href="<?= View::e($base) ?>/projects/show?id=<?= (int)$p['project_id'] ?>" class="table-title-link">
                                    <?= View::e($p['title']) ?>
                                </a>
                                <div class="muted small clamp-1"><?= View::e($p['description']) ?></div>
                            </td>
                            <td><span class="badge badge-neutral"><?= View::e($p['owner_name']) ?></span></td>
                            <td>
                                <div class="mini-progress">
                                    <span><?= $done ?>/<?= $total ?> (<?= $pct ?>%)</span>
                                    <div class="progress-track"><div class="progress-fill" style="width: <?= $pct ?>%"></div></div>
                                </div>
                            </td>
                            <td><?= View::e($p['deadline']) ?></td>
                            <td class="text-right actions-cell">
                                <a href="<?= View::e($base) ?>/projects/show?id=<?= (int)$p['project_id'] ?>" class="btn btn-ghost btn-xs">Open</a>
                                <?php if ($canManage): ?>
                                    <a href="<?= View::e($base) ?>/projects?edit=<?= (int)$p['project_id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                                    <form action="<?= View::e($base) ?>/projects/delete" method="post" class="inline-form" data-confirm="Delete this project and all its tasks?">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="project_id" value="<?= (int)$p['project_id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
