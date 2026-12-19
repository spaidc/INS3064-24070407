<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: AuthController
 */

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\UserModel;

class AuthController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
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

        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password   = (string) ($_POST['password'] ?? '');
        $remember   = isset($_POST['remember_me']);

        $user = $identifier !== '' ? $this->userModel->findByUsernameOrEmail($identifier) : null;

        if ($user && password_verify($password, (string) $user['password'])) {
            Auth::login($user);
            if ($remember) {
                Auth::rememberMe((int) $user['id']);
            }
            $this->setFlash('success', "Welcome back, {$user['username']}!");
            $this->redirect('index.php');
        }

        $this->render('auth/login', [
            'pageTitle'  => 'Login',
            'identifier' => $identifier,
            'error'      => 'Invalid username/email or password.',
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
        Auth::logout();
        session_start();
        $this->setFlash('success', 'You have been logged out safely.');
        $this->redirect('index.php?route=/login');
    }
}
