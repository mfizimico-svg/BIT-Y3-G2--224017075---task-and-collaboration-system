<?php
use App\Support\Auth;
use App\Support\View;

$base = View::base();
$user = Auth::user();
?>
<section class="hero-card">
    <div class="hero-copy">
        <span class="eyebrow">Task &amp; Project Collaboration System</span>
        <h1>Organize projects, assign tasks, and collaborate with clarity.</h1>
        <p class="hero-lead">
            TaskFlow helps teams plan deliverables, assign responsibilities, discuss blockers in task threads,
            and track real-time completion status from one clean workspace.
        </p>

        <div class="hero-actions">
            <?php if ($user): ?>
                <a href="<?= View::e($base) ?>/dashboard" class="btn btn-primary">Open My Dashboard &rarr;</a>
                <a href="<?= View::e($base) ?>/projects" class="btn btn-secondary">Browse Projects</a>
            <?php else: ?>
                <a href="<?= View::e($base) ?>/register" class="btn btn-primary">Get Started &mdash; Sign Up</a>
                <a href="<?= View::e($base) ?>/login" class="btn btn-secondary">Sign In to Workspace</a>
            <?php endif; ?>
        </div>

        <div class="hero-meta-strip">
            <span>&#10003; 4-Entity 3NF MySQL Schema</span>
            <span>&#10003; Role-Based Access</span>
            <span>&#10003; Live JSON Search &amp; Status Updates</span>
        </div>
    </div>

    <div class="hero-preview" aria-label="System Preview">
        <div class="preview-window">
            <div class="preview-top">
                <span class="preview-dot"></span>
                <span class="preview-dot"></span>
                <span class="preview-dot"></span>
                <span class="preview-title">Workspace Preview</span>
            </div>
            <div class="preview-body">
                <div class="preview-project">
                    <div>
                        <strong>Campus Portal Redesign</strong>
                        <div class="muted tiny">Owner: aline_lead &bull; Due 2026-12-20</div>
                    </div>
                    <span class="badge badge-info">67% Done</span>
                </div>
                <div class="progress-track"><div class="progress-fill" style="width: 67%"></div></div>

                <div class="preview-task-list">
                    <div class="preview-task">
                        <span>Design light-mode color tokens</span>
                        <span class="badge priority-high">Done</span>
                    </div>
                    <div class="preview-task">
                        <span>Build responsive navigation bar</span>
                        <span class="badge badge-info">In Progress</span>
                    </div>
                    <div class="preview-task">
                        <span>Write security &amp; CSRF tests</span>
                        <span class="badge priority-urgent">Urgent</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="section-head">
        <span class="eyebrow">Core Capabilities</span>
        <h2>Everything your team needs to deliver on time</h2>
        <p class="muted">Click any module below to explore it. Guests will be prompted to sign in or create an account.</p>
    </div>

    <div class="feature-grid">
        <a href="<?= View::e($base) ?>/projects" class="feature-card" data-requires-auth="Projects Management">
            <div class="feature-icon">01</div>
            <h3>Project Management</h3>
            <p class="muted small">Create team projects, assign owners, set deadlines, and monitor automatic completion progress.</p>
            <span class="feature-link">Open Projects &rarr;</span>
        </a>

        <a href="<?= View::e($base) ?>/tasks" class="feature-card" data-requires-auth="Task Assignment & Tracking">
            <div class="feature-icon">02</div>
            <h3>Task Assignment &amp; Tracking</h3>
            <p class="muted small">Assign tasks with priorities (Low to Urgent), due dates, and filter by status across projects.</p>
            <span class="feature-link">Open Task Board &rarr;</span>
        </a>

        <a href="<?= View::e($base) ?>/tasks" class="feature-card" data-requires-auth="Task Discussions & Comments">
            <div class="feature-icon">03</div>
            <h3>Threaded Comments</h3>
            <p class="muted small">Collaborate directly on tasks with timestamped team comments and role badges.</p>
            <span class="feature-link">View Discussions &rarr;</span>
        </a>

        <a href="<?= View::e($base) ?>/dashboard" class="feature-card" data-requires-auth="Live Workspace Search & KPIs">
            <div class="feature-icon">04</div>
            <h3>Live Search &amp; Instant Status</h3>
            <p class="muted small">Search projects and tasks in real time via JSON API and update task statuses without page reloads.</p>
            <span class="feature-link">Launch Dashboard &rarr;</span>
        </a>
    </div>
</section>

<section class="card system-info-card">
    <div class="card-header">
        <div>
            <span class="eyebrow">System Information</span>
            <h2>How TaskFlow Works</h2>
        </div>
    </div>
    <div class="steps-grid">
        <div class="step-box">
            <span class="step-num">1</span>
            <h3>Sign Up or Sign In</h3>
            <p class="muted small">Create a member account with secure <code>password_hash()</code> authentication or use a seeded team account.</p>
        </div>
        <div class="step-box">
            <span class="step-num">2</span>
            <h3>Create Projects &amp; Tasks</h3>
            <p class="muted small">Organize work into projects with deadlines, then break them down into prioritized, assigned tasks.</p>
        </div>
        <div class="step-box">
            <span class="step-num">3</span>
            <h3>Collaborate &amp; Track</h3>
            <p class="muted small">Post task comments, switch statuses live via AJAX, and monitor completion rates on the dashboard.</p>
        </div>
    </div>
</section>

<!-- Auth Required Modal (shown to guests clicking protected actions) -->
<div class="modal-backdrop" id="authPromptModal" hidden role="dialog" aria-modal="true" aria-labelledby="authModalTitle">
    <div class="modal-card">
        <button type="button" class="modal-close" id="authModalClose" aria-label="Close">&times;</button>
        <div class="brand-mark brand-mark-lg" aria-hidden="true">TF</div>
        <h2 id="authModalTitle">Sign in to continue</h2>
        <p class="muted" id="authModalMessage">
            Please sign in or create a free TaskFlow account to access this workspace feature.
        </p>
        <div class="modal-actions">
            <a href="<?= View::e($base) ?>/login" class="btn btn-primary btn-block">Sign In</a>
            <a href="<?= View::e($base) ?>/register" class="btn btn-secondary btn-block">Create Account (Sign Up)</a>
        </div>
    </div>
</div>
