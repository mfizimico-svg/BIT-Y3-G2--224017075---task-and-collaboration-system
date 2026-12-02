-- Task & Project Collaboration System — Seed Data
-- Student: MFIZI MICO MICO (Reg. No: 224017075)
-- Demo password for all seeded accounts: Password123!

USE `task_collaboration_db`;

-- Password hash generated with PHP password_hash('Password123!', PASSWORD_DEFAULT)
INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `role`) VALUES
(1, 'mico_admin',    'admin@taskflow.local',   '$2y$10$RatuNhHnUkRNuZjZMS/fnuREVPmMOfSx7xXOjINPvEtOBVusXkmiS', 'admin'),
(2, 'aline_lead',    'aline@taskflow.local',   '$2y$10$RatuNhHnUkRNuZjZMS/fnuREVPmMOfSx7xXOjINPvEtOBVusXkmiS', 'manager'),
(3, 'eric_dev',      'eric@taskflow.local',    '$2y$10$RatuNhHnUkRNuZjZMS/fnuREVPmMOfSx7xXOjINPvEtOBVusXkmiS', 'member'),
(4, 'nadia_design',  'nadia@taskflow.local',   '$2y$10$RatuNhHnUkRNuZjZMS/fnuREVPmMOfSx7xXOjINPvEtOBVusXkmiS', 'member');

INSERT INTO `projects` (`project_id`, `title`, `description`, `owner_id`, `deadline`) VALUES
(1, 'Campus Portal Redesign', 'Modernize the student portal UI with responsive layouts, faster navigation, and accessibility improvements.', 2, '2026-12-20'),
(2, 'Mobile Attendance API', 'Build a lightweight JSON REST API for QR-based lecture attendance tracking and weekly reporting.', 1, '2026-12-30'),
(3, 'Library Inventory Audit', 'Digitize textbook barcoding, overdue notifications, and semester stock reconciliation.', 2, '2027-01-15');

INSERT INTO `tasks` (`task_id`, `project_id`, `title`, `description`, `assigned_to`, `status`, `priority`, `due_date`) VALUES
(1, 1, 'Design light-mode color tokens', 'Establish accessible light palette, typography scale, and card spacing in CSS.', 4, 'done', 'high', '2026-12-05'),
(2, 1, 'Build responsive navigation bar', 'Implement mobile drawer toggle and active route highlighting.', 3, 'in_progress', 'high', '2026-12-10'),
(3, 1, 'Create student dashboard widgets', 'Add summary KPI cards and upcoming deadline reminders.', 3, 'review', 'medium', '2026-12-14'),
(4, 2, 'Design 3NF MySQL schema', 'Normalize attendance tables with proper foreign keys and indexes.', 1, 'done', 'urgent', '2026-12-04'),
(5, 2, 'Implement PDO prepared endpoints', 'Add JSON endpoints for check-in validation and live search.', 3, 'in_progress', 'urgent', '2026-12-12'),
(6, 2, 'Write security & CSRF tests', 'Verify session regeneration, XSS escaping, and invalid token rejection.', 2, 'todo', 'high', '2026-12-18'),
(7, 3, 'Export catalog CSV template', 'Prepare sample seed records for 500+ reference textbooks.', 4, 'todo', 'low', '2026-12-22'),
(8, 3, 'Audit barcode scanner compatibility', 'Test USB HID scanner input handling on the web form.', 2, 'in_progress', 'medium', '2026-12-28');

INSERT INTO `comments` (`comment_id`, `task_id`, `user_id`, `body`) VALUES
(1, 1, 2, 'The light slate and indigo palette looks super clean and readable.'),
(2, 1, 4, 'Thanks! Contrast ratios meet WCAG AA across all status badges.'),
(3, 2, 1, 'Make sure the mobile menu closes cleanly when pressing Escape.'),
(4, 3, 2, 'Reviewed the KPI layout; ready for final sign-off after testing on 375px width.'),
(5, 5, 1, 'Please ensure all PDO queries use ATTR_EMULATE_PREPARES => false.'),
(6, 5, 3, 'Confirmed. All search and status endpoints use bound parameters.');
