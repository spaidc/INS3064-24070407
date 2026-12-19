<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: Register View
 */
?>

<section class="card form-card" style="max-width: 500px;">
    <div class="title-row">
        <h1>Create Account</h1>
    </div>

    <form method="post" action="index.php?route=/register" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="username">Username *</label>
            <input
                type="text"
                id="username"
                name="username"
                class="<?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                value="<?= $e($formData['username']) ?>"
                placeholder="3–50 characters (letters, numbers, _)"
                required
            >
            <?php if (isset($errors['username'])): ?><span class="field-error"><?= $e($errors['username']) ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input
                type="email"
                id="email"
                name="email"
                class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                value="<?= $e($formData['email']) ?>"
                placeholder="name@example.com"
                required
            >
            <?php if (isset($errors['email'])): ?><span class="field-error"><?= $e($errors['email']) ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Password (min 8 characters) *</label>
            <input
                type="password"
                id="password"
                name="password"
                class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                required
            >
            <?php if (isset($errors['password'])): ?><span class="field-error"><?= $e($errors['password']) ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password *</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                class="<?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                required
            >
            <?php if (isset($errors['confirm_password'])): ?><span class="field-error"><?= $e($errors['confirm_password']) ?></span><?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Register</button>
    </form>

    <p style="margin-top:16px; text-align:center; font-size:0.9rem; color:#64748b;">
        Already have an account? <a href="index.php?route=/login" style="color:#1e40af; font-weight:600;">Sign in</a>
    </p>
</section>
