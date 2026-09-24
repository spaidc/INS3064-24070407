<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 03 — Exercise A: "Contact Form"
 * Date:         2026-09-24
 */

$name = "";
$email = "";
$phone = "";
$message = "";
$errors = [];
$submittedData = null;

// Process form submission via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Validate Full Name (required, min 2 characters)
    if ($name === "") {
        $errors[] = "Full Name is required.";
    } elseif (mb_strlen($name) < 2) {
        $errors[] = "Full Name must be at least 2 characters long.";
    }

    // Validate Email using filter_var()
    if ($email === "") {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Validate Phone Number using preg_match() (10-11 digits)
    if ($phone === "") {
        $errors[] = "Phone Number is required.";
    } elseif (!preg_match('/^\d{10,11}$/', $phone)) {
        $errors[] = "Phone Number must contain 10 to 11 digits only.";
    }

    // Validate Message (required, min 10 characters)
    if ($message === "") {
        $errors[] = "Message is required.";
    } elseif (mb_strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters long.";
    }

    // Save validated data for the green summary box
    if (empty($errors)) {
        $submittedData = [
            "name"    => $name,
            "email"   => $email,
            "phone"   => $phone,
            "message" => $message,
        ];
    }
}

$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form — Week 03 Exercise A</title>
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
            max-width: 600px;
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
            margin-bottom: 20px;
        }

        .alert {
            border-radius: 10px;
            padding: 16px 18px;
            margin-bottom: 20px;
            font-size: 0.93rem;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-error ul {
            margin-left: 20px;
            margin-top: 6px;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-success p + p {
            margin-top: 6px;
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
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: border-color 0.2s ease;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #1e40af;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.98rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Contact Us</h1>
        <p class="subtitle">INS3064 · Week 03 · Exercise A — Server-side POST Validation</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error" role="alert">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($submittedData !== null): ?>
            <div class="alert alert-success" role="status">
                <strong>Message sent successfully!</strong>
                <p><strong>Name:</strong> <?= $e($submittedData["name"]) ?></p>
                <p><strong>Email:</strong> <?= $e($submittedData["email"]) ?></p>
                <p><strong>Phone:</strong> <?= $e($submittedData["phone"]) ?></p>
                <p><strong>Message:</strong> <?= nl2br($e($submittedData["message"])) ?></p>
            </div>
        <?php endif; ?>

        <!-- novalidate ensures server-side PHP validation runs directly for testing -->
        <form method="post" action="" novalidate>
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="e.g., Giang Anh Tu" value="<?= $e($name) ?>">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="e.g., student@example.com" value="<?= $e($email) ?>">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number (10–11 digits)</label>
                <input type="text" id="phone" name="phone" placeholder="e.g., 0912345678" value="<?= $e($phone) ?>">
            </div>

            <div class="form-group">
                <label for="message">Message (minimum 10 characters)</label>
                <textarea id="message" name="message" placeholder="Write your message here..."><?= $e($message) ?></textarea>
            </div>

            <button type="submit" class="btn-submit">Send Message</button>
        </form>
    </main>
</body>
</html>
