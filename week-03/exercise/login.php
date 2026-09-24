<?php
session_start();
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 03 — Exercise C (Bonus): "Login Form"
 * Date:         2026-09-24
 */

$validUser = "admin";
$validPass = "123456";
$maxAttempts = 3;

// Initialize session attempts counter if missing
if (!isset($_SESSION["attempts"])) {
    $_SESSION["attempts"] = 0;
}

// Handle "Reset Attempts" via GET link or POST button
if (isset($_GET["reset"]) || isset($_POST["reset_attempts"])) {
    $_SESSION["attempts"] = 0;
    header("Location: login.php");
    exit;
}

$username = "";
$statusType = "";
$statusMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($_SESSION["attempts"] >= $maxAttempts) {
        $statusType = "locked";
        $statusMessage = "Account locked after {$maxAttempts} failed login attempts. Click \"Reset Attempts\" to try again.";
    } elseif ($username === $validUser && $password === $validPass) {
        $_SESSION["attempts"] = 0;
        $statusType = "success";
        $statusMessage = "Welcome back, {$validUser}! Login successful and attempt counter has been reset.";
    } else {
        $_SESSION["attempts"]++;
        if ($_SESSION["attempts"] >= $maxAttempts) {
            $statusType = "locked";
            $statusMessage = "Incorrect credentials. Account is now locked after {$maxAttempts} failed attempts.";
        } else {
            $remaining = $maxAttempts - $_SESSION["attempts"];
            $statusType = "error";
            $statusMessage = "Invalid username or password. You have {$remaining} attempt(s) remaining.";
        }
    }
}

$isLocked = $_SESSION["attempts"] >= $maxAttempts;
$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form — Week 03 Exercise C</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 32px 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 460px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 28px 30px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        h1 {
            font-size: 1.6rem;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 18px;
        }

        .attempts-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.88rem;
            margin-bottom: 18px;
        }

        .alert {
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 0.92rem;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-locked {
            background: #fff7ed;
            border: 1px solid #fdba74;
            color: #9a3412;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 6px;
            color: #334155;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
        }

        input:disabled {
            background: #e2e8f0;
            cursor: not-allowed;
            color: #64748b;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #1e3a8a;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.98rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-login:hover:not(:disabled) {
            background: #1d4ed8;
        }

        .btn-login:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .footer-actions {
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.86rem;
            color: #64748b;
        }

        .reset-link {
            color: #1d4ed8;
            font-weight: 600;
            text-decoration: none;
        }

        .reset-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Member Login</h1>
        <p class="subtitle">INS3064 · Week 03 · Exercise C (Bonus) — Session Lockout</p>

        <div class="attempts-bar">
            <span><strong>Failed Attempts:</strong> <?= (int) $_SESSION["attempts"] ?> / <?= $maxAttempts ?></span>
            <span><strong>Status:</strong> <?= $isLocked ? "Locked" : "Active" ?></span>
        </div>

        <?php if ($statusMessage !== ""): ?>
            <div class="alert alert-<?= $e($statusType) ?>" role="alert">
                <?= $e($statusMessage) ?>
            </div>
        <?php elseif ($isLocked): ?>
            <div class="alert alert-locked" role="alert">
                Account locked after <?= $maxAttempts ?> failed attempts. Use "Reset Attempts" below to unlock.
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter username"
                    value="<?= $e($username) ?>"
                    <?= $isLocked ? "disabled" : "" ?>
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password"
                    <?= $isLocked ? "disabled" : "" ?>
                >
            </div>

            <button type="submit" class="btn-login" <?= $isLocked ? "disabled" : "" ?>>
                <?= $isLocked ? "Account Locked" : "Sign In" ?>
            </button>
        </form>

        <div class="footer-actions">
            <span>Demo credentials: <code>admin</code> / <code>123456</code></span>
            <a class="reset-link" href="login.php?reset=1">Reset Attempts</a>
        </div>
    </main>
</body>
</html>
