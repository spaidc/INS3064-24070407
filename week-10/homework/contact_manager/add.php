<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 10 — Homework 10: Contact Manager (Add Contact)
 * Date:         2026-11-20
 */

require_once __DIR__ . '/config.php';

$pageTitle = 'Add Contact';
$errors = [];
$formData = [
    'name'       => '',
    'email'      => '',
    'phone'      => '',
    'group_name' => 'General',
    'notes'      => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateContactInput($pdo, $_POST);
    $errors     = $validation['errors'];
    $formData   = $validation['data'];

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)'
        );
        $stmt->execute([
            ':name'       => $formData['name'],
            ':email'      => $formData['email'],
            ':phone'      => $formData['phone'] !== '' ? $formData['phone'] : null,
            ':group_name' => $formData['group_name'],
            ':notes'      => $formData['notes'] !== '' ? $formData['notes'] : null,
        ]);

        setFlash('success', "Contact '{$formData['name']}' added successfully!");
        redirect('index.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card form-card">
    <div class="page-title-row">
        <h1>Add New Contact</h1>
    </div>

    <form method="post" action="add.php" novalidate>
        <div class="form-group">
            <label for="name">Full Name *</label>
            <input
                type="text"
                id="name"
                name="name"
                class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                value="<?= e($formData['name']) ?>"
                placeholder="e.g., Nguyen Minh Anh"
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
                placeholder="e.g., anh.nguyen@example.com"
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
                placeholder="e.g., 0912345678"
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
            <textarea id="notes" name="notes" placeholder="Optional notes about this contact..."><?= e($formData['notes']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Contact</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
