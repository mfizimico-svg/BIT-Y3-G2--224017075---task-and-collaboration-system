/* TaskFlow — Vanilla JS Interactions, Validation & Fetch API */
document.addEventListener('DOMContentLoaded', () => {
    const baseMeta = document.querySelector('meta[name="app-base"]');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const APP_BASE = baseMeta ? baseMeta.getAttribute('content') : '/collaboration-system/public';
    const CSRF_TOKEN = csrfMeta ? csrfMeta.getAttribute('content') : '';

    const authMeta = document.querySelector('meta[name="is-authenticated"]');
    const IS_AUTHENTICATED = authMeta ? authMeta.getAttribute('content') === '1' : false;

    // 0. Prompt guests to sign in or sign up when clicking protected links
    const authModal = document.getElementById('authPromptModal');
    const authModalClose = document.getElementById('authModalClose');
    const authModalMessage = document.getElementById('authModalMessage');

    if (authModal && !IS_AUTHENTICATED) {
        document.querySelectorAll('[data-requires-auth]').forEach((el) => {
            el.addEventListener('click', (e) => {
                e.preventDefault();
                const featureName = el.getAttribute('data-requires-auth') || 'this workspace feature';
                if (authModalMessage) {
                    authModalMessage.textContent = `Sign in or create a TaskFlow account to access ${featureName}.`;
                }
                authModal.hidden = false;
            });
        });

        if (authModalClose) {
            authModalClose.addEventListener('click', () => {
                authModal.hidden = true;
            });
        }

        authModal.addEventListener('click', (e) => {
            if (e.target === authModal) {
                authModal.hidden = true;
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !authModal.hidden) {
                authModal.hidden = true;
            }
        });
    }

    // 1. Mobile navigation toggle
    const navToggle = document.getElementById('navToggle');
    const mainNav = document.getElementById('mainNav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // 2. Dismissible & auto-dismissing flash alerts
    document.querySelectorAll('.alert').forEach((alertEl) => {
        const closeBtn = alertEl.querySelector('.alert-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => alertEl.remove());
        }
        const delay = parseInt(alertEl.dataset.autoDismiss || '0', 10);
        if (delay > 0) {
            setTimeout(() => alertEl.remove(), delay);
        }
    });

    // 3. Delete confirmation prompts
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const msg = form.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    // 4. Demo account quick-fill on login page
    document.querySelectorAll('[data-fill-login]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const idInput = document.getElementById('identifier');
            const pwInput = document.getElementById('password');
            if (idInput && pwInput) {
                idInput.value = btn.getAttribute('data-fill-login') || '';
                pwInput.value = 'Password123!';
                idInput.focus();
            }
        });
    });

    // 5. Client-side form validation
    document.querySelectorAll('form[data-validate-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            let valid = true;
            form.querySelectorAll('.client-error').forEach((el) => el.remove());
            form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));

            const fields = form.querySelectorAll('input, select, textarea');
            fields.forEach((field) => {
                if (field.type === 'hidden' || field.disabled) return;

                let errMsg = '';
                const val = field.value.trim();
                const minLen = field.getAttribute('minlength') ? parseInt(field.getAttribute('minlength'), 10) : 0;

                if (field.hasAttribute('required') && val === '') {
                    errMsg = 'This field is required.';
                } else if (minLen > 0 && val !== '' && val.length < minLen) {
                    errMsg = `Must be at least ${minLen} characters.`;
                } else if (field.type === 'email' && val !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                    errMsg = 'Please enter a valid email address.';
                }

                if (field.name === 'password_confirm') {
                    const pw = form.querySelector('input[name="password"]');
                    if (pw && pw.value !== field.value) {
                        errMsg = 'Passwords do not match.';
                    }
                }

                if (errMsg) {
                    valid = false;
                    field.classList.add('is-invalid');
                    const small = document.createElement('small');
                    small.className = 'field-error client-error';
                    small.textContent = errMsg;
                    field.insertAdjacentElement('afterend', small);
                }
            });

            if (!valid) {
                e.preventDefault();
            }
        });
    });

    // 6. Toast helper
    function showToast(message) {
        const existing = document.querySelector('.toast');
        if (existing) existing.remove();
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2800);
    }

    // 7. Live AJAX task status update (/api/tasks/status)
    document.querySelectorAll('.js-status-switch').forEach((selectEl) => {
        selectEl.addEventListener('change', async () => {
            const taskId = parseInt(selectEl.dataset.taskId || '0', 10);
            const status = selectEl.value;
            selectEl.disabled = true;

            try {
                const res = await fetch(`${APP_BASE}/api/tasks/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ task_id: taskId, status }),
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.error || 'Could not update status');
                }
                showToast(`Task #${taskId} updated to "${status.replace('_', ' ')}"`);

                // Update dashboard KPI numbers if present
                if (data.stats) {
                    const total = parseInt(data.stats.total || 0, 10);
                    const done = parseInt(data.stats.done_count || 0, 10);
                    const pct = total > 0 ? Math.round((done / total) * 100) : 0;
                    const compEl = document.getElementById('statCompletion');
                    if (compEl) compEl.textContent = `${pct}%`;
                }
            } catch (err) {
                showToast(err.message || 'Status update failed');
            } finally {
                selectEl.disabled = false;
            }
        });
    });

    // 8. Live AJAX workspace search (/api/search)
    const searchInput = document.getElementById('liveSearchInput');
    const statusFilter = document.getElementById('liveStatusFilter');
    const priorityFilter = document.getElementById('livePriorityFilter');
    const resultsContainer = document.getElementById('liveSearchResults');

    if (searchInput && resultsContainer) {
        let timer = null;

        const escapeHtml = (str) => String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

        async function runLiveSearch() {
            const q = searchInput.value.trim();
            const status = statusFilter ? statusFilter.value : '';
            const priority = priorityFilter ? priorityFilter.value : '';

            if (!q && !status && !priority) {
                resultsContainer.hidden = true;
                resultsContainer.innerHTML = '';
                return;
            }

            const params = new URLSearchParams({ q, status, priority });
            try {
                const res = await fetch(`${APP_BASE}/api/search?${params.toString()}`);
                const data = await res.json();
                if (!res.ok || !data.ok) return;

                const items = [];
                (data.projects || []).forEach((p) => {
                    items.push(`
                        <article class="live-result-item">
                            <span class="badge badge-info">Project</span>
                            <h4 style="margin:.4rem 0 .2rem"><a href="${APP_BASE}/projects/show?id=${p.project_id}">${escapeHtml(p.title)}</a></h4>
                            <p class="muted small" style="margin:0">Owner: ${escapeHtml(p.owner_name)} &bull; Due ${escapeHtml(p.deadline)}</p>
                        </article>
                    `);
                });
                (data.tasks || []).forEach((t) => {
                    items.push(`
                        <article class="live-result-item">
                            <span class="badge priority-${escapeHtml(t.priority)}">${escapeHtml(t.priority)}</span>
                            <h4 style="margin:.4rem 0 .2rem"><a href="${APP_BASE}/tasks/show?id=${t.task_id}">${escapeHtml(t.title)}</a></h4>
                            <p class="muted small" style="margin:0">${escapeHtml(t.project_title)} &bull; ${escapeHtml(t.assignee_name)} &bull; ${escapeHtml(t.status.replace('_', ' '))}</p>
                        </article>
                    `);
                });

                resultsContainer.hidden = false;
                resultsContainer.innerHTML = items.length
                    ? items.join('')
                    : '<p class="empty-state" style="grid-column:1/-1">No matching projects or tasks found.</p>';
            } catch (e) {
                // Silent network fallback
            }
        }

        const scheduleSearch = () => {
            clearTimeout(timer);
            timer = setTimeout(runLiveSearch, 220);
        };

        searchInput.addEventListener('input', scheduleSearch);
        if (statusFilter) statusFilter.addEventListener('change', runLiveSearch);
        if (priorityFilter) priorityFilter.addEventListener('change', runLiveSearch);
    }
});
