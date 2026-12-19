<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 13 — Exercise C (Bonus): 403 Unauthorized Page
 */

require_once __DIR__ . '/config.php';

http_response_code(403);
$pageTitle = '403 Forbidden';

require_once __DIR__ . '/includes/header.php';
?>

<section class="card auth-card" style="max-width: 560px; text-align: center;">
    <h1 style="color:#b91c1c;">403 — Forbidden (Unauthorized)</h1>
    <p class="sub" style="margin-top:8px;">
        You do not have permission to access this resource. Administrator privileges are required.
    </p>
    <a href="dashboard.php" class="btn btn-accent">&larr; Back to Dashboard</a>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
