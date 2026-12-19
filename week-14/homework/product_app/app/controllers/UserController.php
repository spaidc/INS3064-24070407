<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: UserController (Profile & Change Password)
 */

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\UserModel;

class UserController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        Auth::requireAuth();
        $this->userModel = new UserModel();
    }

    public function profile(): void
    {
        $user = Auth::user();
        $this->render('user/profile', [
            'pageTitle' => 'My Profile',
            'user'      => $user,
            'errors'    => [],
            'email'     => (string) ($user['email'] ?? ''),
        ]);
    }

    public function updateProfile(): void
    {
        Csrf::verifyOrAbort();

        $user = Auth::user();
        if ($user === null) {
            $this->redirect('index.php?route=/login');
        }

        $newEmail = trim((string) ($_POST['email'] ?? ''));
        $errors = [];

        if ($newEmail === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif ($this->userModel->emailExists($newEmail, (int) $user['id'])) {
            $errors['email'] = 'This email address is already used by another account.';
        }

        if (!empty($errors)) {
            $this->render('user/profile', [
                'pageTitle' => 'My Profile',
                'user'      => $user,
                'errors'    => $errors,
                'email'     => $newEmail,
            ]);
            return;
        }

        $this->userModel->updateEmail((int) $user['id'], $newEmail);
        $this->setFlash('success', 'Profile email updated successfully!');
        $this->redirect('index.php?route=/profile');
    }

    public function showChangePassword(): void
    {
        $this->render('user/change-password', [
            'pageTitle' => 'Change Password',
            'errors'    => [],
        ]);
    }

    public function changePassword(): void
    {
        Csrf::verifyOrAbort();

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $user = $this->userModel->findByIdWithPassword($userId);
        if ($user === null) {
            $this->redirect('index.php?route=/login');
        }

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword     = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        $errors = [];

        if (!password_verify($currentPassword, (string) $user['password'])) {
            $errors['current_password'] = 'Current password is incorrect.';
        }

        if ($newPassword === '') {
            $errors['new_password'] = 'New password is required.';
        } elseif (strlen($newPassword) < 8) {
            $errors['new_password'] = 'New password must be at least 8 characters.';
        }

        if ($confirmPassword !== $newPassword) {
            $errors['confirm_password'] = 'New passwords do not match.';
        }

        if (!empty($errors)) {
            $this->render('user/change-password', [
                'pageTitle' => 'Change Password',
                'errors'    => $errors,
            ]);
            return;
        }

        $this->userModel->updatePassword($userId, $newPassword);
        session_regenerate_id(true);
        Csrf::generate();
        $this->setFlash('success', 'Password changed successfully!');
        $this->redirect('index.php?route=/profile');
    }
}
