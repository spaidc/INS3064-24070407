<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 10 — Homework 10: Contact Manager (List & Search)
 * Date:         2026-11-20
 */

require_once __DIR__ . '/config.php';

$pageTitle = 'All Contacts';

// Search term from GET query
$search = trim((string) ($_GET['search'] ?? ''));

// Safe column sorting via strict allowlist
$allowedSortColumns = [
    'name'       => 'name',
    'email'      => 'email',
    'group_name' => 'group_name',
    'created_at' => 'created_at',
];

$sort = (string) ($_GET['sort'] ?? 'created_at');
if (!array_key_exists($sort, $allowedSortColumns)) {
    $sort = 'created_at';
}

$dir = strtolower((string) ($_GET['dir'] ?? 'desc'));
if (!in_array($dir, ['asc', 'desc'], true)) {
    $dir = 'desc';
}

$orderBySql = $allowedSortColumns[$sort] . ' ' . strtoupper($dir);

// Fetch contacts using PDO prepared statements
if ($search !== '') {
    $stmt = $pdo->prepare(
        "SELECT id, name, email, phone, group_name, notes, created_at
         FROM contacts
         WHERE name LIKE :search_name OR email LIKE :search_email
         ORDER BY {$orderBySql}"
    );
    $likeTerm = '%' . $search . '%';
    $stmt->execute([
        ':search_name'  => $likeTerm,
        ':search_email' => $likeTerm,
    ]);
} else {
    $stmt = $pdo->prepare(
        "SELECT id, name, email, phone, group_name, notes, created_at
         FROM contacts
         ORDER BY {$orderBySql}"
    );
    $stmt->execute();
}

$contacts = $stmt->fetchAll();

// Total contacts in database
$totalStmt = $pdo->prepare('SELECT COUNT(*) AS total FROM contacts');
$totalStmt->execute();
$totalContacts = (int) $totalStmt->fetch()['total'];

/**
 * Build a sort link preserving the active search term and toggling sort direction.
 */
function buildSortUrl(string $column, string $currentSort, string $currentDir, string $search): string
{
    $nextDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';
    $params = ['sort' => $column, 'dir' => $nextDir];
    if ($search !== '') {
        $params['search'] = $search;
    }
    return 'index.php?' . http_build_query($params);
}

function sortIndicator(string $column, string $currentSort, string $currentDir): string
{
    if ($currentSort !== $column) {
        return '';
    }
    return $currentDir === 'asc' ? '▲' : '▼';
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <div class="page-title-row">
        <h1>Contact Directory</h1>
        <span class="count-badge">
            Total Contacts: <?= $totalContacts ?>
            <?php if ($search !== ''): ?>
                (Showing <?= count($contacts) ?> match<?= count($contacts) === 1 ? '' : 'es' ?>)
            <?php endif; ?>
        </span>
    </div>

    <form method="get" action="index.php" class="search-bar">
        <input type="hidden" name="sort" value="<?= e($sort) ?>">
        <input type="hidden" name="dir" value="<?= e($dir) ?>">
        <input
            type="text"
            name="search"
            placeholder="Search by name or email..."
            value="<?= e($search) ?>"
            aria-label="Search contacts by name or email"
        >
        <button type="submit" class="btn btn-accent">Search</button>
        <?php if ($search !== ''): ?>
            <a href="index.php" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
        <a href="add.php" class="btn btn-primary">+ Add New Contact</a>
    </form>

    <?php if (empty($contacts)): ?>
        <div class="empty-state">
            <?php if ($search !== ''): ?>
                <p>No contacts matched "<strong><?= e($search) ?></strong>".</p>
            <?php else: ?>
                <p>Your contact directory is empty. Click "+ Add New Contact" to add your first entry.</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>
                            <a href="<?= e(buildSortUrl('name', $sort, $dir, $search)) ?>">
                                Name <?= sortIndicator('name', $sort, $dir) ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?= e(buildSortUrl('email', $sort, $dir, $search)) ?>">
                                Email <?= sortIndicator('email', $sort, $dir) ?>
                            </a>
                        </th>
                        <th>Phone</th>
                        <th>
                            <a href="<?= e(buildSortUrl('group_name', $sort, $dir, $search)) ?>">
                                Group <?= sortIndicator('group_name', $sort, $dir) ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?= e(buildSortUrl('created_at', $sort, $dir, $search)) ?>">
                                Created At <?= sortIndicator('created_at', $sort, $dir) ?>
                            </a>
                        </th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><strong><?= e($contact['name']) ?></strong></td>
                            <td><?= e($contact['email']) ?></td>
                            <td><?= e($contact['phone'] !== null && $contact['phone'] !== '' ? $contact['phone'] : '—') ?></td>
                            <td><span class="group-pill"><?= e($contact['group_name']) ?></span></td>
                            <td><?= e(date('d M Y, H:i', strtotime((string) $contact['created_at']))) ?></td>
                            <td>
                                <div class="actions-group">
                                    <a href="edit.php?id=<?= e($contact['id']) ?>" class="btn btn-accent btn-sm">Edit</a>
                                    <a href="delete.php?id=<?= e($contact['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
