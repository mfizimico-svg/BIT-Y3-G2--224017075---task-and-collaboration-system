<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\User;
use App\Services\AuthValidator;
use App\Services\Csrf;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

final class AuthController {
    public function showLogin(): void {
        if (Auth::check()) {
            header('Location: ' . Auth::BASE . '/dashboard', true, 303);
            exit;
        }
        View::render('auth/login', [
            'pageTitle' => 'Sign In — TaskFlow',
            'errors'    => Flash::errors(),
        ]);
    }

    public function login(): void {
        Csrf::verifyPost();

        $identifier = trim((string)($_POST['identifier'] ?? ''));
        $password   = (string)($_POST['password'] ?? '');

        $errors = AuthValidator::validateLogin($_POST);
        if (!empty($errors)) {
            Flash::setOld(['identifier' => $identifier]);
            Flash::setErrors($errors);
            Flash::set('error', 'Please enter your username/email and password.');
            header('Location: ' . Auth::BASE . '/login', true, 303);
            exit;
        }

        $user = User::findByEmailOrUsername($identifier);
        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            Flash::setOld(['identifier' => $identifier]);
            Flash::set('error', 'Invalid credentials. Please check your username/email and password.');
            header('Location: ' . Auth::BASE . '/login', true, 303);
            exit;
        }

        Flash::clearOld();
        Auth::login($user);
        Flash::set('success', 'Welcome back, ' . $user['username'] . '!');
        header('Location: ' . Auth::BASE . '/dashboard', true, 303);
        exit;
    }

    public function showRegister(): void {
        if (Auth::check()) {
            header('Location: ' . Auth::BASE . '/dashboard', true, 303);
            exit;
        }
        View::render('auth/register', [
            'pageTitle' => 'Create Account — TaskFlow',
            'errors'    => Flash::errors(),
        ]);
    }

    public function register(): void {
        Csrf::verifyPost();

        $username = trim((string)($_POST['username'] ?? ''));
        $email    = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $errors = AuthValidator::validateRegistration($_POST);
        if (!empty($errors)) {
            Flash::setOld(['username' => $username, 'email' => $email]);
            Flash::setErrors($errors);
            Flash::set('error', 'Please fix the highlighted fields.');
            header('Location: ' . Auth::BASE . '/register', true, 303);
            exit;
        }

        if (User::existsDuplicate($username, $email)) {
            Flash::setOld(['username' => $username, 'email' => $email]);
            Flash::setErrors(['email' => 'Username or email is already registered.']);
            Flash::set('error', 'An account with that username or email already exists.');
            header('Location: ' . Auth::BASE . '/register', true, 303);
            exit;
        }

        $userId = User::create($username, $email, $password, 'member');
        $newUser = User::findById($userId);
        if ($newUser) {
            Auth::login($newUser);
        }

        Flash::clearOld();
        Flash::set('success', 'Account created successfully! Welcome to TaskFlow.');
        header('Location: ' . Auth::BASE . '/dashboard', true, 303);
        exit;
    }

    public function logout(): void {
        Auth::logout();
        Flash::set('info', 'You have been signed out safely.');
        header('Location: ' . Auth::BASE . '/login', true, 303);
        exit;
    }
}
