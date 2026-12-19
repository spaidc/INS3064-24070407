<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: Change Password View
 */
?>

<section class="card form-card" style="max-width: 520px;">
    <div class="title-row">
        <h1>Change Password</h1>
    </div>

    <form method="post" action="index.php?route=/change-password/update" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="current_password">Current Password *</label>
            <input
                type="password"
                id="current_password"
                name="current_password"
                class="<?= isset($errors['current_password']) ? 'is-invalid' : '' ?>"
                required
            >
            <?php if (isset($errors['current_password'])): ?><span class="field-error"><?= $e($errors['current_password']) ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="new_password">New Password (min 8 characters) *</label>
            <input
                type="password"
                id="new_password"
                name="new_password"
                class="<?= isset($errors['new_password']) ? 'is-invalid' : '' ?>"
                required
            >
            <?php if (isset($errors['new_password'])): ?><span class="field-error"><?= $e($errors['new_password']) ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm New Password *</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                class="<?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                required
            >
            <?php if (isset($errors['confirm_password'])): ?><span class="field-error"><?= $e($errors['confirm_password']) ?></span><?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Password</button>
            <a href="index.php?route=/profile" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>
