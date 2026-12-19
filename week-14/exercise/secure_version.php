<?php
/**
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Assignment:   Week 14 - Exercise C (Hardened Replacement for vulnerable.php)
 * Date:         2026-12-19
 *
 * Fixes all 17 vulnerabilities documented in security_audit.md:
 * PDO prepared statements (EMULATE_PREPARES => false), password_hash/verify,
 * session_regenerate_id, CSRF hash_equals tokens, htmlspecialchars escaping,
 * secure finfo/size/random-name upload handling, generic errors, and headers.
 */

declare(strict_types=1);

require_once __DIR__ . '/secure_app/config.php';

$pdo = getDB();
$errors = [];
$messages = [];
$searchTerm = '';
$searchResults = [];

// 1 & 10. Handle POST mutations with mandatory CSRF verification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCSRF();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'login') {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $errors[] = 'Please provide both username and password.';
        } else {
            // 5 & 16. Prepared statement (no string concatenation)
            $stmt = $pdo->prepare(
                'SELECT id, username, email, password_hash, bio FROM users WHERE username = :username LIMIT 1'
            );
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();

            // 6 & 8. password_verify + generic error prevents user enumeration
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Invalid username or password.';
            } else {
                // 7. Prevent session fixation
                session_regenerate_id(true);
                generateCSRFToken();
                $_SESSION['user'] = [
                    'id'       => (int) $user['id'],
                    'username' => $user['username'],
                    'email'    => $user['email'],
                    'bio'      => $user['bio'],
                ];
                $messages[] = 'Signed in securely as ' . $user['username'] . '.';
            }
        }
    } elseif ($action === 'logout') {
        $_SESSION = [];
        session_regenerate_id(true);
        generateCSRFToken();
        $messages[] = 'Logged out safely.';
    } elseif ($action === 'update_bio') {
        if (empty($_SESSION['user']['id'])) {
            http_response_code(401);
            $errors[] = 'Authentication required to update your bio.';
        } else {
            $bio = trim((string) ($_POST['bio'] ?? ''));
            if (mb_strlen($bio) > 255) {
                $errors[] = 'Bio must be 255 characters or fewer.';
            } else {
                // 9. Parameterized UPDATE scoped to authenticated session user_id
                $stmt = $pdo->prepare('UPDATE users SET bio = :bio WHERE id = :id');
                $stmt->execute([
                    ':bio' => $bio,
                    ':id'  => (int) $_SESSION['user']['id'],
                ]);
                $_SESSION['user']['bio'] = $bio;
                // 11. Output is escaped later with e()
                $messages[] = 'Bio updated safely to: ' . $bio;
            }
        }
    } elseif ($action === 'upload_avatar') {
        if (empty($_SESSION['user']['id'])) {
            http_response_code(401);
            $errors[] = 'Authentication required to upload an avatar.';
        } elseif (!isset($_FILES['avatar']) || !is_array($_FILES['avatar'])) {
            $errors[] = 'No avatar file received.';
        } else {
            $file = $_FILES['avatar'];
            $maxBytes = 2 * 1024 * 1024; // 13. Strict 2 MB cap

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'Upload failed with error code ' . (int) $file['error'] . '.';
            } elseif ($file['size'] <= 0 || $file['size'] > $maxBytes) {
                $errors[] = 'Avatar must be between 1 byte and 2 MB.';
            } elseif (!is_uploaded_file($file['tmp_name'])) {
                $errors[] = 'Invalid upload source.';
            } else {
                // 12. Real MIME detection + extension verification + getimagesize
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                $allowed = [
                    'image/jpeg' => ['jpg', 'jpeg'],
                    'image/png'  => ['png'],
                    'image/gif'  => ['gif'],
                    'image/webp' => ['webp'],
                ];
                $originalName = basename((string) $file['name']);
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                if (!is_string($mime) || !isset($allowed[$mime]) || !in_array($ext, $allowed[$mime], true)) {
                    $errors[] = 'Only genuine JPEG, PNG, GIF, or WebP images are permitted.';
                } elseif (@getimagesize($file['tmp_name']) === false) {
                    $errors[] = 'Uploaded file failed image validation.';
                } else {
                    if (!is_dir(SECURE_UPLOAD_DIR)) {
                        mkdir(SECURE_UPLOAD_DIR, 0750, true);
                    }
                    // 14. Random non-guessable name stored in protected secure_uploads/
                    $storedName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime][0];
                    if (move_uploaded_file($file['tmp_name'], SECURE_UPLOAD_DIR . '/' . $storedName)) {
                        $ins = $pdo->prepare(
                            'INSERT INTO uploaded_files (user_id, original_name, stored_name, mime_type, file_size)
                             VALUES (:uid, :orig, :stored, :mime, :size)'
                        );
                        $ins->execute([
                            ':uid'    => (int) $_SESSION['user']['id'],
                            ':orig'   => mb_substr($originalName, 0, 255),
                            ':stored' => $storedName,
                            ':mime'   => $mime,
                            ':size'   => (int) $file['size'],
                        ]);
                        // 15. Original name escaped on output
                        $messages[] = 'Uploaded securely: ' . $originalName . ' (stored as ' . $storedName . ')';
                    } else {
                        $errors[] = 'Could not save uploaded avatar.';
                    }
                }
            }
        }
    }
}

// 3 & 4. Parameterized user search with escaped output
if (isset($_GET['q'])) {
    $searchTerm = trim((string) $_GET['q']);
    if ($searchTerm !== '') {
        $stmt = $pdo->prepare(
            'SELECT id, username, email, bio FROM users WHERE username LIKE :q OR email LIKE :q2 ORDER BY id ASC LIMIT 25'
        );
        $like = '%' . $searchTerm . '%';
        $stmt->execute([':q' => $like, ':q2' => $like]);
        $searchResults = $stmt->fetchAll();
    }
}

$currentUser = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hardened Application — Week 14 Exercise C</title>
    <link rel="stylesheet" href="secure_app/style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Hardened Replacement (`secure_version.php`)</h1>
        <p class="muted">
            Addresses all 17 vulnerabilities identified in <a href="security_audit.md">security_audit.md</a>.
            <?php if ($currentUser): ?>
                Signed in as <strong><?= e($currentUser['username']) ?></strong>.
            <?php else: ?>
                Not signed in (demo user: <code>alice</code> / <code>SecurePass123!</code>).
            <?php endif; ?>
        </p>

        <?php foreach ($messages as $msg): ?>
            <div class="alert alert-success"><?= e($msg) ?></div>
        <?php endforeach; ?>
        <?php foreach ($errors as $err): ?>
            <div class="alert alert-error"><?= e($err) ?></div>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <h2>1. Search Users (Prepared Statement + XSS Escaped)</h2>
        <form method="get" action="secure_version.php">
            <div class="form-group">
                <label for="q">Username or Email Query</label>
                <input type="text" id="q" name="q" value="<?= e($searchTerm) ?>" placeholder="Search users...">
            </div>
            <button type="submit" class="btn">Search</button>
        </form>

        <?php if ($searchTerm !== ''): ?>
            <p class="muted" style="margin-top: 0.75rem;">
                Showing results for: <strong><?= e($searchTerm) ?></strong> (<?= count($searchResults) ?> found)
            </p>
            <?php if (!empty($searchResults)): ?>
                <table>
                    <thead><tr><th>Username</th><th>Email</th><th>Bio</th></tr></thead>
                    <tbody>
                    <?php foreach ($searchResults as $row): ?>
                        <tr>
                            <td><?= e($row['username']) ?></td>
                            <td><?= e($row['email']) ?></td>
                            <td><?= e($row['bio']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>2. Authentication (CSRF + Prepared Statement + password_verify + session_regenerate_id)</h2>
        <?php if (!$currentUser): ?>
            <form method="post" action="secure_version.php">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label for="login_user">Username</label>
                    <input type="text" id="login_user" name="username" required>
                </div>
                <div class="form-group">
                    <label for="login_pass">Password</label>
                    <input type="password" id="login_pass" name="password" required>
                </div>
                <button type="submit" class="btn">Sign In</button>
            </form>
        <?php else: ?>
            <form method="post" action="secure_version.php">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="btn btn-danger">Log Out</button>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($currentUser): ?>
        <div class="card">
            <h2>3. Update Profile Bio (CSRF + Auth + Prepared Statement)</h2>
            <form method="post" action="secure_version.php">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="update_bio">
                <div class="form-group">
                    <label for="bio">Bio</label>
                    <input type="text" id="bio" name="bio" value="<?= e($currentUser['bio']) ?>" maxlength="255">
                </div>
                <button type="submit" class="btn">Update Bio</button>
            </form>
        </div>

        <div class="card">
            <h2>4. Upload Avatar (CSRF + finfo_file + 2 MB Cap + Protected Directory)</h2>
            <form method="post" action="secure_version.php" enctype="multipart/form-data">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="upload_avatar">
                <div class="form-group">
                    <label for="avatar">Avatar Image</label>
                    <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp" required>
                </div>
                <button type="submit" class="btn">Upload Avatar</button>
            </form>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
