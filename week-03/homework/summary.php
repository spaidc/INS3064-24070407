<?php
session_start();
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 03 — Homework 03: Page 3 — Summary Page
 * Date:         2026-12-19
 */

// Handle "Start Over" via POST or query parameter
if (($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["start_over"])) || isset($_GET["reset"])) {
    session_unset();
    session_destroy();
    header("Location: register.php");
    exit;
}

// Session guard: ensure both registration and survey steps are completed
if (empty($_SESSION["registration"]) || empty($_SESSION["survey"])) {
    header("Location: register.php");
    exit;
}

$reg = $_SESSION["registration"];
$survey = $_SESSION["survey"];

$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 3: Summary — Week 03 Homework 03</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-wrap">
        <div class="stepper" aria-label="Registration progress">
            <div class="step is-done">1. Registration ✓</div>
            <div class="step is-done">2. Developer Survey ✓</div>
            <div class="step is-active">3. Summary</div>
        </div>

        <section class="card">
            <div class="thank-you-banner">
                <h2>Thank you, <?= $e($reg["full_name"]) ?>!</h2>
                <p>Your registration and developer survey responses have been saved for this session.</p>
            </div>

            <div class="summary-section">
                <h3>Registration Information</h3>
                <div class="summary-row">
                    <span class="summary-key">Full Name</span>
                    <span class="summary-val"><?= $e($reg["full_name"]) ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-key">Email Address</span>
                    <span class="summary-val"><?= $e($reg["email"]) ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-key">Age</span>
                    <span class="summary-val"><?= $e($reg["age"]) ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-key">Gender</span>
                    <span class="summary-val"><?= $e($reg["gender"]) ?></span>
                </div>
            </div>

            <div class="summary-section">
                <h3>Developer Survey</h3>
                <div class="summary-row">
                    <span class="summary-key">Favorite Language</span>
                    <span class="summary-val"><?= $e($survey["favorite_language"]) ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-key">Experience Level</span>
                    <span class="summary-val"><?= $e($survey["experience_level"]) ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-key">Selected Interests</span>
                    <div class="summary-val">
                        <div class="tag-list">
                            <?php foreach ($survey["interests"] as $interest): ?>
                                <span class="tag"><?= $e($interest) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <form method="post" action="summary.php" class="form-actions">
                <a href="survey.php" class="btn btn-secondary">&larr; Edit Survey</a>
                <button type="submit" name="start_over" value="1" class="btn btn-danger">
                    Start Over (Clear Session)
                </button>
            </form>
        </section>
    </main>
</body>
</html>
