<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Services\Csrf;
use App\Services\ProjectValidator;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

final class ProjectController {
    public function index(): void {
        Auth::requireLogin();

        $search = trim((string)($_GET['q'] ?? ''));
        $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;

        $projects = Project::all($search);
        $users    = User::all();
        $editing  = $editId > 0 ? Project::findById($editId) : null;

        View::render('projects/index', [
            'pageTitle' => 'Projects — TaskFlow',
            'projects'  => $projects,
            'users'     => $users,
            'editing'   => $editing,
            'search'    => $search,
            'errors'    => Flash::errors(),
        ]);
    }

    public function show(): void {
        Auth::requireLogin();

        $projectId = (int)($_GET['id'] ?? 0);
        $project   = Project::findById($projectId);

        if (!$project) {
            Flash::set('error', 'Project not found.');
            header('Location: ' . Auth::BASE . '/projects', true, 303);
            exit;
        }

        $tasks = Task::all(['project_id' => $projectId]);
        $users = User::all();

        View::render('projects/show', [
            'pageTitle' => $project['title'] . ' — TaskFlow',
            'project'   => $project,
            'tasks'     => $tasks,
            'users'     => $users,
            'errors'    => Flash::errors(),
        ]);
    }

    public function save(): void {
        Auth::requireLogin();
        Csrf::verifyPost();

        $projectId   = (int)($_POST['project_id'] ?? 0);
        $title       = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $ownerId     = (int)($_POST['owner_id'] ?? Auth::id());
        $deadline    = trim((string)($_POST['deadline'] ?? ''));

        $errors = ProjectValidator::validate([
            'title'       => $title,
            'description' => $description,
            'owner_id'    => $ownerId,
            'deadline'    => $deadline,
        ]);

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            Flash::set('error', 'Please fix the validation errors in the project form.');
            $redirect = $projectId > 0 ? '/projects?edit=' . $projectId : '/projects';
            header('Location: ' . Auth::BASE . $redirect, true, 303);
            exit;
        }

        if ($projectId > 0) {
            $existing = Project::findById($projectId);
            if (!$existing) {
                Flash::set('error', 'Project not found.');
                header('Location: ' . Auth::BASE . '/projects', true, 303);
                exit;
            }
            if (!Auth::isManagerOrAdmin() && (int)$existing['owner_id'] !== Auth::id()) {
                Flash::set('error', 'Only the project owner, manager, or admin can edit this project.');
                header('Location: ' . Auth::BASE . '/projects', true, 303);
                exit;
            }
            Project::update($projectId, $title, $description, $ownerId, $deadline);
            Flash::clearOld();
            Flash::set('success', 'Project updated successfully.');
        } else {
            $newId = Project::create($title, $description, $ownerId, $deadline);
            Flash::clearOld();
            Flash::set('success', 'Project "' . $title . '" created successfully.');
            header('Location: ' . Auth::BASE . '/projects/show?id=' . $newId, true, 303);
            exit;
        }

        header('Location: ' . Auth::BASE . '/projects', true, 303);
        exit;
    }

    public function delete(): void {
        Auth::requireLogin();
        Csrf::verifyPost();

        $projectId = (int)($_POST['project_id'] ?? 0);
        $existing  = Project::findById($projectId);

        if (!$existing) {
            Flash::set('error', 'Project not found.');
            header('Location: ' . Auth::BASE . '/projects', true, 303);
            exit;
        }

        if (!Auth::isManagerOrAdmin() && (int)$existing['owner_id'] !== Auth::id()) {
            Flash::set('error', 'You do not have permission to delete this project.');
            header('Location: ' . Auth::BASE . '/projects', true, 303);
            exit;
        }

        Project::delete($projectId);
        Flash::set('success', 'Project and its associated tasks were deleted.');
        header('Location: ' . Auth::BASE . '/projects', true, 303);
        exit;
    }
}
