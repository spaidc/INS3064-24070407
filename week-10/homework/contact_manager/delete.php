<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 10 — Homework 10: Contact Manager (Delete Confirmation & Action)
 * Date:         2026-11-20
 */

require_once __DIR__ . '/config.php';

$pageTitle = 'Delete Contact';

// Perform deletion strictly on POST confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($deleteId === false || $deleteId === null || $deleteId <= 0) {
        setFlash('error', 'Invalid contact ID.');
        redirect('index.php');
    }

    $delStmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
    $delStmt->execute([':id' => $deleteId]);

    if ($delStmt->rowCount() > 0) {
        setFlash('success', 'Contact deleted successfully!');
    } else {
        setFlash('error', 'Contact was not found or already deleted.');
    }
    redirect('index.php');
}

// On GET: fetch contact details for confirmation dialog
$contactId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$contact = null;

if ($contactId !== false && $contactId !== null && $contactId > 0) {
    $stmt = $pdo->prepare('SELECT id, name, email, phone, group_name, notes FROM contacts WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $contactId]);
    $contact = $stmt->fetch() ?: null;
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card confirm-box">
    <?php if ($contact === null): ?>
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
            <p><strong>Name:</strong> <?= e($contact['name']) ?></p>
            <p><strong>Email:</strong> <?= e($contact['email']) ?></p>
            <p><strong>Phone:</strong> <?= e($contact['phone'] ?: '—') ?></p>
            <p><strong>Group:</strong> <?= e($contact['group_name']) ?></p>
            <p><strong>Notes:</strong> <?= e($contact['notes'] ?: '—') ?></p>
        </div>

        <form method="post" action="delete.php" class="form-actions">
            <input type="hidden" name="id" value="<?= e($contact['id']) ?>">
            <button type="submit" class="btn btn-danger">Confirm Delete</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
