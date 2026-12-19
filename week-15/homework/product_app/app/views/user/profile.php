<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: User Profile View
 */
?>

<section class="card form-card">
    <div class="title-row">
        <h1>My Profile</h1>
        <a href="index.php?route=/change-password" class="btn btn-secondary">Change Password</a>
    </div>

    <div class="confirm-details" style="margin-top: 0;">
        <p><strong>Username:</strong> <?= $e($user['username'] ?? '') ?></p>
        <p><strong>Member Since:</strong> <?= $e($user['created_at'] ?? '') ?></p>
    </div>

    <form method="post" action="index.php?route=/profile/update" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="email">Email Address *</label>
            <input
                type="email"
                id="email"
                name="email"
                class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                value="<?= $e($email) ?>"
                required
            >
            <?php if (isset($errors['email'])): ?><span class="field-error"><?= $e($errors['email']) ?></span><?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-accent">Update Email</button>
            <a href="index.php" class="btn btn-secondary">&larr; Back to Products</a>
        </div>
    </form>
</section>
