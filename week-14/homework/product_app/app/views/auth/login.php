<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Homework 13: Login View
 */
?>

<section class="card form-card" style="max-width: 480px;">
    <div class="title-row">
        <h1>Sign In</h1>
    </div>
    <p style="color:#64748b; font-size:0.88rem; margin-bottom:16px;">
        Demo account: <code>demo</code> / <code>password123</code> (or register your own account).
    </p>

    <?php if (!empty($error)): ?>
        <div class="flash flash-error" role="alert"><?= $e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?route=/login" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="identifier">Username or Email</label>
            <input
                type="text"
                id="identifier"
                name="identifier"
                value="<?= $e($identifier) ?>"
                placeholder="Enter username or email"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter password"
                required
            >
        </div>

        <div style="display:flex; align-items:center; gap:8px; margin-bottom:18px;">
            <input type="checkbox" id="remember_me" name="remember_me" value="1">
            <label for="remember_me" style="margin:0; font-size:0.92rem;">Remember me for 30 days</label>
        </div>

        <button type="submit" class="btn btn-accent" style="width:100%;">Sign In</button>
    </form>

    <p style="margin-top:16px; text-align:center; font-size:0.9rem; color:#64748b;">
        New user? <a href="index.php?route=/register" style="color:#0d9488; font-weight:600;">Create an account</a>
    </p>
</section>
