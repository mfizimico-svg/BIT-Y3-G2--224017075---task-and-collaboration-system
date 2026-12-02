# Test Plan — TaskFlow (Task & Project Collaboration System)

**Student:** MFIZI MICO MICO (Reg. No.: 224017075)  
**Total Test Cases:** 12 (Happy Paths + Failure / Security Paths)

| ID | Category | Scenario | Steps | Expected Result | Type |
|---|---|---|---|---|---|
| **TC-01** | Auth (Register) | Register new team member | Navigate to `/register`, enter unique username, valid email, matching 8+ char password, submit. | Account created with `password_hash()`, user logged in, redirected to `/dashboard` with welcome flash. | Happy |
| **TC-02** | Auth (Register) | Duplicate email or short password | Submit `/register` with `admin@taskflow.local` or 4-char password. | Client/server validation blocks submission; error flash & inline field error shown; no DB row inserted. | Failure |
| **TC-03** | Auth (Login) | Valid login with demo account | Go to `/login`, click `mico_admin` demo chip (or type `mico_admin` / `Password123!`), submit. | `password_verify()` succeeds, session ID regenerated, redirected to `/dashboard`. | Happy |
| **TC-04** | Auth (Login) | Invalid password | Submit `/login` with `mico_admin` and `WrongPass!`. | Login rejected, generic error message displayed, user remains on `/login`. | Failure |
| **TC-05** | Security (CSRF) | POST without valid CSRF token | Submit a `POST` request to `/projects/save` with missing/tampered `csrf_token`. | Server returns HTTP `403` and rejects request with security error flash. | Failure |
| **TC-06** | Security (XSS) | Script injection in project title/comment | Create a task comment containing `<script>alert('xss')</script>`. | Comment is stored safely and rendered as literal escaped text via `htmlspecialchars()`, no script executes. | Failure |
| **TC-07** | Projects CRUD | Create, view, edit, and delete project | On `/projects`, create a new project, open `/projects/show?id=...`, edit its deadline, then delete it. | Project appears in list, detail view renders, update persists, delete removes project & cascades tasks. | Happy |
| **TC-08** | Projects Validation | Create project with empty title / short description | Submit `/projects/save` with title `"ab"` and description `"short"`. | Validation rejects request, preserves old input, displays field-level error messages. | Failure |
| **TC-09** | Tasks CRUD | Create, filter, and edit task | On `/tasks`, create a `high` priority task assigned to `eric_dev`, filter by `high`, edit title/due date. | Task saved with FK to project & user, filter shows matching rows, edits persist in MySQL. | Happy |
| **TC-10** | Comments | Post and delete task comment | Open `/tasks/show?id=1`, post a comment, verify it renders with author & timestamp, then delete own comment. | Comment saved via prepared statement, displayed in thread, and removed on delete. | Happy |
| **TC-11** | JSON API (Search) | Live workspace search via `fetch()` | On `/dashboard`, type `"API"` in Live Workspace Search and select `Urgent` priority. | `GET /api/search?q=API&priority=urgent` returns HTTP 200 JSON; matching project/tasks render without reload. | Happy |
| **TC-12** | JSON API (Status) | Async task status update via `fetch()` | Change a task status dropdown on `/dashboard` or `/tasks` to `Done`, then refresh page. | `POST /api/tasks/status` returns `{ok: true}`, toast appears, completion % updates, change persists after reload. | Happy |
| **TC-13** | RBAC | Non-admin accesses `/users` | Log in as `eric_dev` (`member`) and navigate to `/users`. | `Auth::requireAdmin()` denies access and redirects to `/dashboard` with error flash. | Failure |
