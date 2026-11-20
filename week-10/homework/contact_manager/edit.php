<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 10 — Homework 10: Contact Manager (Edit Contact)
 * Date:         2026-11-20
 */

require_once __DIR__ . '/config.php';

$pageTitle = 'Edit Contact';

$contactId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$contact = null;

if ($contactId !== false && $contactId !== null && $contactId > 0) {
    $stmt = $pdo->prepare('SELECT id, name, email, phone, group_name, notes FROM contacts WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $contactId]);
    $contact = $stmt->fetch() ?: null;
}

$errors = [];
$formData = [
    'name'       => (string) ($contact['name'] ?? ''),
    'email'      => (string) ($contact['email'] ?? ''),
    'phone'      => (string) ($contact['phone'] ?? ''),
    'group_name' => (string) ($contact['group_name'] ?? 'General'),
    'notes'      => (string) ($contact['notes'] ?? ''),
];

if ($contact !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateContactInput($pdo, $_POST, (int) $contact['id']);
    $errors     = $validation['errors'];
    $formData   = $validation['data'];

    if (empty($errors)) {
        $upd = $pdo->prepare(
            'UPDATE contacts
             SET name = :name,
                 email = :email,
                 phone = :phone,
                 group_name = :group_name,
                 notes = :notes
             WHERE id = :id'
        );
        $upd->execute([
            ':name'       => $formData['name'],
            ':email'      => $formData['email'],
            ':phone'      => $formData['phone'] !== '' ? $formData['phone'] : null,
            ':group_name' => $formData['group_name'],
            ':notes'      => $formData['notes'] !== '' ? $formData['notes'] : null,
            ':id'         => (int) $contact['id'],
        ]);

        setFlash('success', "Contact '{$formData['name']}' updated successfully!");
        redirect('index.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card form-card">
    <?php if ($contact === null): ?>
        <div class="flash flash-error" role="alert">
            Contact not found. The requested record does not exist or may have been deleted.
        </div>
        <a href="index.php" class="btn btn-secondary">&larr; Back to Contact Directory</a>
    <?php else: ?>
        <div class="page-title-row">
            <h1>Edit Contact #<?= e($contact['id']) ?></h1>
        </div>

        <form method="post" action="edit.php?id=<?= e($contact['id']) ?>" novalidate>
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                    value="<?= e($formData['name']) ?>"
                    required
                >
                <?php if (isset($errors['name'])): ?>
                    <span class="field-error"><?= e($errors['name']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                    value="<?= e($formData['email']) ?>"
                    required
                >
                <?php if (isset($errors['email'])): ?>
                    <span class="field-error"><?= e($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="<?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                    value="<?= e($formData['phone']) ?>"
                >
                <?php if (isset($errors['phone'])): ?>
                    <span class="field-error"><?= e($errors['phone']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="group_name">Group</label>
                <select id="group_name" name="group_name">
                    <?php foreach (CONTACT_GROUPS as $group): ?>
                        <option value="<?= e($group) ?>" <?= $formData['group_name'] === $group ? 'selected' : '' ?>>
                            <?= e($group) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes"><?= e($formData['notes']) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-accent">Update Contact</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
