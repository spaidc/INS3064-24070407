<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: AuthController
 */

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\RateLimiter;
use App\Core\Security;
use App\Models\UserModel;

class AuthController extends Controller
{
    private UserModel $userModel;
    private RateLimiter $rateLimiter;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->rateLimiter = new RateLimiter();
    }

    public function showLogin(): void
    {
        Auth::requireGuest();
        $this->render('auth/login', [
            'pageTitle'  => 'Login',
            'identifier' => '',
            'error'      => '',
        ]);
    }

    public function login(): void
    {
        Auth::requireGuest();
        Csrf::verifyOrAbort();

        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password   = (string) ($_POST['password'] ?? '');
        $remember   = isset($_POST['remember_me']);
        $limitKey   = 'login:' . Security::clientIp();

        if ($this->rateLimiter->tooManyAttempts($limitKey)) {
            $minutes = $this->rateLimiter->remainingMinutes($limitKey);
            http_response_code(429);
            $this->render('auth/login', [
                'pageTitle'  => 'Login',
                'identifier' => $identifier,
                'error'      => "Too many failed login attempts. Please wait {$minutes} minute(s) before trying again.",
            ]);
            return;
        }

        $user = $identifier !== '' ? $this->userModel->findByUsernameOrEmail($identifier) : null;

        if ($user && password_verify($password, (string) $user['password'])) {
            $this->rateLimiter->clear($limitKey);
            Auth::login($user);
            if ($remember) {
                Auth::rememberMe((int) $user['id']);
            }
            $this->setFlash('success', "Welcome back, {$user['username']}!");
            $this->redirect('index.php');
        }

        $this->rateLimiter->hit($limitKey);
        $remaining = $this->rateLimiter->remainingAttempts($limitKey);
        if ($remaining === 0) {
            $minutes = $this->rateLimiter->remainingMinutes($limitKey);
            $errorMsg = "Too many failed login attempts. Account login is locked for {$minutes} minute(s).";
        } else {
            $errorMsg = "Invalid username/email or password. ({$remaining} attempt(s) remaining before temporary lockout.)";
        }

        $this->render('auth/login', [
            'pageTitle'  => 'Login',
            'identifier' => $identifier,
            'error'      => $errorMsg,
        ]);
    }

    public function showRegister(): void
    {
        Auth::requireGuest();
        $this->render('auth/register', [
            'pageTitle' => 'Register',
            'errors'    => [],
            'formData'  => ['username' => '', 'email' => ''],
        ]);
    }

    public function register(): void
    {
        Auth::requireGuest();
        Csrf::verifyOrAbort();

        $username        = trim((string) ($_POST['username'] ?? ''));
        $email           = trim((string) ($_POST['email'] ?? ''));
        $password        = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        $errors = [];

        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
            $errors['username'] = 'Username must be 3–50 characters (letters, numbers, underscores only).';
        } elseif ($this->userModel->usernameExists($username)) {
            $errors['username'] = 'Username is already taken.';
        }

        if ($email === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif ($this->userModel->emailExists($email)) {
            $errors['email'] = 'Email address is already registered.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if ($confirmPassword !== $password) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        if (!empty($errors)) {
            $this->render('auth/register', [
                'pageTitle' => 'Register',
                'errors'    => $errors,
                'formData'  => ['username' => $username, 'email' => $email],
            ]);
            return;
        }

        $this->userModel->create($username, $email, $password);
        $this->setFlash('success', 'Account created successfully! Please log in.');
        $this->redirect('index.php?route=/login');
    }

    public function logout(): void
    {
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect('index.php');
        }

        Csrf::verifyOrAbort();
        Auth::logout();
        session_start();
        Csrf::generate();
        $this->setFlash('success', 'You have been logged out safely.');
        $this->redirect('index.php?route=/login');
    }
}
