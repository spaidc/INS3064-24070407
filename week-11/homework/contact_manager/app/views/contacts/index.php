<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 11 — Homework 11: Contact List View
 */

$buildSortUrl = static function (string $column) use ($sort, $dir, $search): string {
    $nextDir = ($sort === $column && $dir === 'asc') ? 'desc' : 'asc';
    $params = [
        'route' => '/',
        'sort'  => $column,
        'dir'   => $nextDir,
    ];
    if ($search !== '') {
        $params['search'] = $search;
    }
    return 'index.php?' . http_build_query($params);
};

$sortIcon = static function (string $column) use ($sort, $dir): string {
    if ($sort !== $column) {
        return '';
    }
    return $dir === 'asc' ? '▲' : '▼';
};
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
        <input type="hidden" name="route" value="/">
        <input type="hidden" name="sort" value="<?= $e($sort) ?>">
        <input type="hidden" name="dir" value="<?= $e($dir) ?>">
        <input
            type="text"
            name="search"
            placeholder="Search by name or email..."
            value="<?= $e($search) ?>"
            aria-label="Search contacts by name or email"
        >
        <button type="submit" class="btn btn-accent">Search</button>
        <?php if ($search !== ''): ?>
            <a href="index.php" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
        <a href="index.php?route=/create" class="btn btn-primary">+ Add New Contact</a>
    </form>

    <?php if (empty($contacts)): ?>
        <div class="empty-state">
            <?php if ($search !== ''): ?>
                <p>No contacts matched "<strong><?= $e($search) ?></strong>".</p>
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
                            <a href="<?= $e($buildSortUrl('name')) ?>">
                                Name <?= $sortIcon('name') ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?= $e($buildSortUrl('email')) ?>">
                                Email <?= $sortIcon('email') ?>
                            </a>
                        </th>
                        <th>Phone</th>
                        <th>
                            <a href="<?= $e($buildSortUrl('group_name')) ?>">
                                Group <?= $sortIcon('group_name') ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?= $e($buildSortUrl('created_at')) ?>">
                                Created At <?= $sortIcon('created_at') ?>
                            </a>
                        </th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><strong><?= $e($contact['name']) ?></strong></td>
                            <td><?= $e($contact['email']) ?></td>
                            <td><?= $e($contact['phone'] !== null && $contact['phone'] !== '' ? $contact['phone'] : '—') ?></td>
                            <td><span class="group-pill"><?= $e($contact['group_name']) ?></span></td>
                            <td><?= $e(date('d M Y, H:i', strtotime((string) $contact['created_at']))) ?></td>
                            <td>
                                <div class="actions-group">
                                    <a href="index.php?route=/edit&amp;id=<?= $e($contact['id']) ?>" class="btn btn-accent btn-sm">Edit</a>
                                    <a href="index.php?route=/delete&amp;id=<?= $e($contact['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
