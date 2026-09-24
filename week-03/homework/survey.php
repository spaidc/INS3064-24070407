<?php
session_start();
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 03 — Homework 03: Page 2 — Survey Form
 * Date:         2026-09-24
 */

// Session guard: redirect back to Step 1 if registration data is missing
if (empty($_SESSION["registration"])) {
    header("Location: register.php");
    exit;
}

$languages = ["PHP", "JavaScript", "Python", "Java", "C++", "Other"];
$experienceLevels = ["Beginner", "Intermediate", "Advanced"];
$interestOptions = [
    "Web Development",
    "Mobile Apps",
    "Data Science",
    "Cybersecurity",
    "AI/ML",
    "UI/UX Design",
];

// Sticky defaults
$favoriteLanguage = $_SESSION["survey"]["favorite_language"] ?? "";
$experienceLevel  = $_SESSION["survey"]["experience_level"] ?? "";
$selectedInterests = $_SESSION["survey"]["interests"] ?? [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $favoriteLanguage = $_POST["favorite_language"] ?? "";
    $experienceLevel  = $_POST["experience_level"] ?? "";
    $rawInterests     = $_POST["interests"] ?? [];
    $selectedInterests = is_array($rawInterests) ? array_values(array_intersect($rawInterests, $interestOptions)) : [];

    // Validate dropdown selection
    if ($favoriteLanguage === "" || !in_array($favoriteLanguage, $languages, true)) {
        $errors["favorite_language"] = "Please choose your favorite programming language.";
    }

    // Validate radio button selection
    if ($experienceLevel === "" || !in_array($experienceLevel, $experienceLevels, true)) {
        $errors["experience_level"] = "Please select your experience level.";
    }

    // Validate at least one interest checkbox is selected
    if (count($selectedInterests) < 1) {
        $errors["interests"] = "Please select at least one area of interest.";
    }

    // Merge survey data into session and redirect to summary
    if (empty($errors)) {
        $_SESSION["survey"] = [
            "favorite_language" => $favoriteLanguage,
            "experience_level"  => $experienceLevel,
            "interests"         => $selectedInterests,
        ];

        header("Location: summary.php");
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
    <title>Step 2: Developer Survey — Week 03 Homework 03</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-wrap">
        <div class="stepper" aria-label="Registration progress">
            <div class="step is-done">1. Registration ✓</div>
            <div class="step is-active">2. Developer Survey</div>
            <div class="step">3. Summary</div>
        </div>

        <section class="card">
            <header class="card-header">
                <h1>Developer Survey</h1>
                <p>Welcome, <strong><?= $e($_SESSION["registration"]["full_name"]) ?></strong>! Step 2 of 3 — Tell us about your technical interests.</p>
            </header>

            <?php if (!empty($errors)): ?>
                <div class="alert-banner" role="alert">
                    Please complete all required survey fields before continuing.
                </div>
            <?php endif; ?>

            <form method="post" action="survey.php" novalidate>
                <div class="form-group">
                    <label class="field-label" for="favorite_language">
                        Favorite Programming Language <span class="required-mark">*</span>
                    </label>
                    <select
                        id="favorite_language"
                        name="favorite_language"
                        class="<?= isset($errors['favorite_language']) ? 'is-invalid' : '' ?>"
                    >
                        <option value="">-- Select a language --</option>
                        <?php foreach ($languages as $lang): ?>
                            <option value="<?= $e($lang) ?>" <?= $favoriteLanguage === $lang ? "selected" : "" ?>>
                                <?= $e($lang) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors["favorite_language"])): ?>
                        <span class="field-error"><?= $e($errors["favorite_language"]) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <span class="field-label">Experience Level <span class="required-mark">*</span></span>
                    <div class="option-group">
                        <?php foreach ($experienceLevels as $level): ?>
                            <label class="option-pill">
                                <input
                                    type="radio"
                                    name="experience_level"
                                    value="<?= $e($level) ?>"
                                    <?= $experienceLevel === $level ? "checked" : "" ?>
                                >
                                <span><?= $e($level) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if (isset($errors["experience_level"])): ?>
                        <span class="field-error"><?= $e($errors["experience_level"]) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <span class="field-label">Interests (select at least one) <span class="required-mark">*</span></span>
                    <div class="option-grid">
                        <?php foreach ($interestOptions as $interest): ?>
                            <label class="option-pill">
                                <input
                                    type="checkbox"
                                    name="interests[]"
                                    value="<?= $e($interest) ?>"
                                    <?= in_array($interest, $selectedInterests, true) ? "checked" : "" ?>
                                >
                                <span><?= $e($interest) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if (isset($errors["interests"])): ?>
                        <span class="field-error"><?= $e($errors["interests"]) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <a href="register.php" class="btn btn-secondary">&larr; Back</a>
                    <button type="submit" class="btn btn-primary" style="width: auto; flex: 1;">
                        Finish &amp; View Summary &rarr;
                    </button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
