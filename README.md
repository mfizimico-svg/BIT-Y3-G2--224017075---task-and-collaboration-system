# TaskFlow — Task & Project Collaboration System

**Student:** MFIZI MICO  
**Registration No.:** 224017075  
**Assignment No.:** 28 (Group 2)  
**Scope:** Teams create projects, assign tasks, comment, and track status.

---

## 1. Tech Stack & Architecture
- **Front-end:** Semantic HTML5, Responsive Light-Themed CSS3 (no Bootstrap/frameworks), Vanilla JavaScript (ES6+ DOM, client-side validation, `fetch()` AJAX).
- **Back-end:** Vanilla PHP 8.1+ with MVC structure, PSR-4-style autoloading (`App\`), sessions, and PDO prepared statements (`ATTR_EMULATE_PREPARES => false`).
- **Database:** MySQL / MariaDB (InnoDB, `utf8mb4`, 3NF schema with 4 entities and FK constraints).

### Folder Structure
```text
collaboration-system/
├── index.php                  # Root redirect to /public/
├── README.md
├── TEST_PLAN.md
├── database/
│   ├── schema.sql             # 3NF DDL (users, projects, tasks, comments)
│   ├── seed.sql               # Sample users, projects, tasks, comments
│   └── setup.sql              # Combined setup script
├── public/
│   ├── .htaccess              # Apache mod_rewrite front-controller rules
│   ├── index.php              # Front controller & route table
│   └── assets/
│       ├── style.css          # Light-themed responsive stylesheet
│       └── app.js             # Validation, live search, AJAX status updates
└── src/
    ├── Config/Database.php    # PDO singleton connection
    ├── Controllers/           # Auth, Dashboard, Project, Task, Comment, User, Api
    ├── Models/                # User, Project, Task, Comment (PDO queries)
    ├── Services/              # Csrf, AuthValidator, ProjectValidator, TaskValidator, CommentValidator
    ├── Support/               # autoload.php, Auth.php, Flash.php, View.php
    └── Views/                 # Layouts, auth, dashboard, projects, tasks, users
```

---

## 2. Database Schema (3NF)
1. **`users`** — `user_id` (PK), `username` (UNIQUE), `email` (UNIQUE), `password_hash`, `role` (`admin` | `manager` | `member`), `created_at`
2. **`projects`** — `project_id` (PK), `title`, `description`, `owner_id` (FK → `users.user_id`), `deadline`, `created_at`
3. **`tasks`** — `task_id` (PK), `project_id` (FK → `projects.project_id` ON DELETE CASCADE), `title`, `description`, `assigned_to` (FK → `users.user_id`), `status` (`todo` | `in_progress` | `review` | `done`), `priority` (`low` | `medium` | `high` | `urgent`), `due_date`, `created_at`
4. **`comments`** — `comment_id` (PK), `task_id` (FK → `tasks.task_id` ON DELETE CASCADE), `user_id` (FK → `users.user_id` ON DELETE CASCADE), `body`, `created_at`

---

## 3. Setup Instructions (XAMPP)
1. Place this folder at `C:\xampp\htdocs\collaboration-system`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Import the database:
   - Open `http://localhost/phpmyadmin`, create or select `task_collaboration_db`, and import `database/schema.sql` followed by `database/seed.sql` (or run `SOURCE database/setup.sql;` in MySQL CLI).
4. Configure DB credentials if needed (defaults in `src/Config/Database.php` or environment variables):
   - `DB_HOST`: `127.0.0.1`
   - `DB_PORT`: `3306`
   - `DB_NAME`: `task_collaboration_db`
   - `DB_USER`: `root`
   - `DB_PASS`: *(empty string by default in XAMPP)*
5. Open in browser: `http://localhost/collaboration-system/public/`

### Demo Credentials (Password for all: `Password123!`)
| Role | Username | Email |
|---|---|---|
| Admin | `mico_admin` | `admin@taskflow.local` |
| Manager | `aline_lead` | `aline@taskflow.local` |
| Member | `eric_dev` | `eric@taskflow.local` |
| Member | `nadia_design` | `nadia@taskflow.local` |

---

## 4. Application Routes
| Method | Route | Description |
|---|---|---|
| `GET` | `/` or `/home` | Public homepage with system overview & sign-in/sign-up prompt for protected features |
| `GET` | `/dashboard` | Workspace KPIs, live search, assigned tasks, recent comments (auth required) |
| `GET/POST` | `/login` | Sign in form & authentication |
| `GET/POST` | `/register` | New member registration |
| `GET/POST` | `/logout` | Destroy session & redirect |
| `GET` | `/projects` | List/filter projects & create/edit form |
| `GET` | `/projects/show?id={id}` | Project detail view with progress & task list |
| `POST` | `/projects/save` | Create or update project |
| `POST` | `/projects/delete` | Delete project (owner/manager/admin) |
| `GET` | `/tasks` | Filterable task board & create/edit form |
| `GET` | `/tasks/show?id={id}` | Task detail view & comment thread |
| `POST` | `/tasks/save` | Create or update task |
| `POST` | `/tasks/delete` | Delete task |
| `POST` | `/comments/store` | Post comment on a task |
| `POST` | `/comments/delete` | Delete comment (author/admin) |
| `GET` | `/users` | Admin team member management |
| `POST` | `/users/save` | Admin create/update user |
| `POST` | `/users/delete` | Admin delete user |
| `GET` | `/api/search?q=...` | **JSON API:** Live search across projects & tasks |
| `POST` | `/api/tasks/status` | **JSON API:** Instant async task status update (CSRF protected) |
| `GET` | `/api/stats` | **JSON API:** Live workspace statistics |

---

## 5. Security Checklist
- **XSS Prevention:** All dynamic output escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` via `View::e()`.
- **SQL Injection Prevention:** 100% PDO prepared statements with `PDO::ATTR_EMULATE_PREPARES => false`.
- **CSRF Protection:** Cryptographic per-session token (`bin2hex(random_bytes(32))`) verified on all `POST` forms (`Csrf::verifyPost()`) and AJAX `POST` requests via `X-CSRF-TOKEN` (`Csrf::verifyJsonPost()`).
- **Authentication & Sessions:** `password_hash(..., PASSWORD_DEFAULT)` and `password_verify()`, plus `session_regenerate_id(true)` on login/logout.
- **Validation:** Dual-layer validation (HTML5 + `app.js` client-side + PHP `*Validator.php` server-side).
- ## Project Demonstration Video

Watch our project demonstration:

[Watch Video](https://github.com/mfizimico-svg/BIT-Y3-G2--224017075---task-and-collaboration-system/blob/main/project_demo_compressed.mp4)## Project Demonstration Video

[Watch Project Demonstration](./project_demo_compressed.mp4)## Project Demonstration Video

[## 6. Project Demonstration Video

This video demonstrates the main features and functionality of our Task & Project Collaboration System, including project management, task assignment, comments, and status tracking.

### Watch Project Demonstration

[▶ CLICK HERE TO WATCH OUR PROJECT DEMONSTRATION](https://drive.google.com/file/d/1L3gf4lMI94h-O6WTQy4OmM3bQKMyPeIg/view?usp=drive_link)


