<?php
session_start();
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 03 — Homework 03: Page 1 — Registration Form
 * Date:         2026-09-24
 */

$allowedGenders = ["Male", "Female", "Other"];

// Pre-populate sticky values from previous session data (if returning) or empty defaults
$fullName = $_SESSION["registration"]["full_name"] ?? "";
$email    = $_SESSION["registration"]["email"] ?? "";
$ageRaw   = isset($_SESSION["registration"]["age"]) ? (string) $_SESSION["registration"]["age"] : "";
$gender   = $_SESSION["registration"]["gender"] ?? "";
$errors   = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName        = trim($_POST["full_name"] ?? "");
    $email           = trim($_POST["email"] ?? "");
    $password        = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";
    $ageRaw          = trim($_POST["age"] ?? "");
    $gender          = $_POST["gender"] ?? "";

    // Server-side validation for every field
    if ($fullName === "") {
        $errors["full_name"] = "Full name is required.";
    } elseif (mb_strlen($fullName) < 2) {
        $errors["full_name"] = "Full name must be at least 2 characters.";
    }

    if ($email === "") {
        $errors["email"] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address (e.g., name@example.com).";
    }

    if ($password === "") {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters long.";
    }

    if ($confirmPassword === "") {
        $errors["confirm_password"] = "Please confirm your password.";
    } elseif ($confirmPassword !== $password) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    $ageInt = filter_var($ageRaw, FILTER_VALIDATE_INT);
    if ($ageRaw === "") {
        $errors["age"] = "Age is required.";
    } elseif ($ageInt === false || $ageInt < 10 || $ageInt > 100) {
        $errors["age"] = "Age must be a whole number between 10 and 100.";
    }

    if ($gender === "" || !in_array($gender, $allowedGenders, true)) {
        $errors["gender"] = "Please select a gender option.";
    }

    // Store registration info in $_SESSION and redirect to Step 2
    if (empty($errors)) {
        $_SESSION["registration"] = [
            "full_name"     => $fullName,
            "email"         => $email,
            "age"           => $ageInt,
            "gender"        => $gender,
            "password_hash" => password_hash($password, PASSWORD_DEFAULT),
        ];

        header("Location: survey.php");
        exit;
    }
}

$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1: Registration — Week 03 Homework 03</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-wrap">
        <div class="stepper" aria-label="Registration progress">
            <div class="step is-active">1. Registration</div>
            <div class="step">2. Developer Survey</div>
            <div class="step">3. Summary</div>
        </div>

        <section class="card">
            <header class="card-header">
                <h1>Create Your Profile</h1>
                <p>Step 1 of 3 — Fill in your registration details to continue to the survey.</p>
            </header>

            <?php if (!empty($errors)): ?>
                <div class="alert-banner" role="alert">
                    Please review the highlighted fields below and correct the validation errors.
                </div>
            <?php endif; ?>

            <!-- novalidate allows testing server-side validation rules directly -->
            <form method="post" action="register.php" novalidate>
                <div class="form-group">
                    <label class="field-label" for="full_name">
                        Full Name <span class="required-mark">*</span>
                    </label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        class="<?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                        placeholder="e.g., Giang Anh Tu"
                        value="<?= $e($fullName) ?>"
                        required
                    >
                    <?php if (isset($errors["full_name"])): ?>
                        <span class="field-error"><?= $e($errors["full_name"]) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="field-label" for="email">
                        Email Address <span class="required-mark">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        placeholder="e.g., student@vnuis.edu.vn"
                        value="<?= $e($email) ?>"
                        required
                    >
                    <?php if (isset($errors["email"])): ?>
                        <span class="field-error"><?= $e($errors["email"]) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="field-label" for="password">
                        Password (min 6 characters) <span class="required-mark">*</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                        placeholder="Enter at least 6 characters"
                        minlength="6"
                        required
                    >
                    <?php if (isset($errors["password"])): ?>
                        <span class="field-error"><?= $e($errors["password"]) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="field-label" for="confirm_password">
                        Confirm Password <span class="required-mark">*</span>
                    </label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        class="<?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                        placeholder="Re-enter your password"
                        required
                    >
                    <?php if (isset($errors["confirm_password"])): ?>
                        <span class="field-error"><?= $e($errors["confirm_password"]) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="field-label" for="age">
                        Age (10–100) <span class="required-mark">*</span>
                    </label>
                    <input
                        type="number"
                        id="age"
                        name="age"
                        class="<?= isset($errors['age']) ? 'is-invalid' : '' ?>"
                        min="10"
                        max="100"
                        placeholder="e.g., 20"
                        value="<?= $e($ageRaw) ?>"
                        required
                    >
                    <?php if (isset($errors["age"])): ?>
                        <span class="field-error"><?= $e($errors["age"]) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <span class="field-label">Gender <span class="required-mark">*</span></span>
                    <div class="option-group">
                        <?php foreach ($allowedGenders as $g): ?>
                            <label class="option-pill">
                                <input
                                    type="radio"
                                    name="gender"
                                    value="<?= $e($g) ?>"
                                    <?= $gender === $g ? "checked" : "" ?>
                                >
                                <span><?= $e($g) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if (isset($errors["gender"])): ?>
                        <span class="field-error"><?= $e($errors["gender"]) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Next: Continue to Survey &rarr;</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
