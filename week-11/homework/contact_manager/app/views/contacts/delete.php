<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Homework 11: Delete Contact Confirmation View
 */
?>

<section class="card confirm-box">
    <?php if (empty($contact)): ?>
        <div class="flash flash-error" role="alert">
            Contact not found. Unable to confirm deletion.
        </div>
        <a href="index.php" class="btn btn-secondary">&larr; Back to Contact Directory</a>
    <?php else: ?>
        <div class="page-title-row">
            <h1>Delete Contact</h1>
        </div>

        <p>Are you sure you want to delete this contact? This action cannot be undone.</p>

        <div class="confirm-details">
            <p><strong>Name:</strong> <?= $e($contact['name']) ?></p>
            <p><strong>Email:</strong> <?= $e($contact['email']) ?></p>
            <p><strong>Phone:</strong> <?= $e($contact['phone'] ?: '—') ?></p>
            <p><strong>Group:</strong> <?= $e($contact['group_name']) ?></p>
            <p><strong>Notes:</strong> <?= $e($contact['notes'] ?: '—') ?></p>
        </div>

        <form method="post" action="index.php?route=/delete" class="form-actions">
            <input type="hidden" name="id" value="<?= $e($contact['id']) ?>">
            <button type="submit" class="btn btn-danger">Confirm Delete</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php endif; ?>
</section>
