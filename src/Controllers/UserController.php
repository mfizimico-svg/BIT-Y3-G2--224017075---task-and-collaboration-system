<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\User;
use App\Services\AuthValidator;
use App\Services\Csrf;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

final class UserController {
    public function index(): void {
        Auth::requireAdmin();

        $editId  = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        $users   = User::all();
        $editing = $editId > 0 ? User::findById($editId) : null;

        View::render('users/index', [
            'pageTitle' => 'Team Members — TaskFlow',
            'users'     => $users,
            'editing'   => $editing,
            'errors'    => Flash::errors(),
        ]);
    }

    public function save(): void {
        Auth::requireAdmin();
        Csrf::verifyPost();

        $userId   = (int)($_POST['user_id'] ?? 0);
        $username = trim((string)($_POST['username'] ?? ''));
        $email    = trim((string)($_POST['email'] ?? ''));
        $role     = (string)($_POST['role'] ?? 'member');
        $password = (string)($_POST['password'] ?? '');
        $isEdit   = $userId > 0;

        $errors = AuthValidator::validateAdminUserSave($_POST, $isEdit);
        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            Flash::set('error', 'Please correct the errors in the user form.');
            $redirect = $isEdit ? '/users?edit=' . $userId : '/users';
            header('Location: ' . Auth::BASE . $redirect, true, 303);
            exit;
        }

        if (User::existsDuplicate($username, $email, $isEdit ? $userId : null)) {
            Flash::setOld($_POST);
            Flash::setErrors(['email' => 'Username or email is already in use.']);
            Flash::set('error', 'Username or email is already taken.');
            $redirect = $isEdit ? '/users?edit=' . $userId : '/users';
            header('Location: ' . Auth::BASE . $redirect, true, 303);
            exit;
        }

        if ($isEdit) {
            User::update($userId, $username, $email, $role, $password);
            Flash::clearOld();
            Flash::set('success', 'Team member updated successfully.');
        } else {
            User::create($username, $email, $password, $role);
            Flash::clearOld();
            Flash::set('success', 'Team member created successfully.');
        }

        header('Location: ' . Auth::BASE . '/users', true, 303);
        exit;
    }

    public function delete(): void {
        Auth::requireAdmin();
        Csrf::verifyPost();

        $userId = (int)($_POST['user_id'] ?? 0);
        if ($userId === Auth::id()) {
            Flash::set('error', 'You cannot delete your own active admin account.');
            header('Location: ' . Auth::BASE . '/users', true, 303);
            exit;
        }

        try {
            User::delete($userId);
            Flash::set('success', 'Team member deleted.');
        } catch (\PDOException $e) {
            Flash::set('error', 'Cannot delete this user because they own projects or have assigned tasks. Reassign those first.');
        }

        header('Location: ' . Auth::BASE . '/users', true, 303);
        exit;
    }
}
