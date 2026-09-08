<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 01 — Exercise B: "Personal Info Page"
 * Date:         2026-09-08
 */

// Ensure timestamps reflect the local Vietnam timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Store personal information in PHP variables
$name = "Giang Anh Tu";
$studentId = "24070407";
$age = 20;
$hobbies = [
    "Web Development & UI Prototyping",
    "Digital Photography",
    "Reading Technology Articles",
    "Listening to Lo-fi & Indie Music"
];

// Generate current date and time strings using date()
$currentDate = date("l, d F Y");
$currentTime = date("H:i:s");

// Helper closure for safe HTML output
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            line-height: 1.6;
        }

        .card {
            background: #ffffff;
            width: 100%;
            max-width: 560px;
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .card-header {
            background: #1e3a8a;
            color: #ffffff;
            padding: 28px 32px;
        }

        .card-header h1 {
            font-size: 1.65rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 0.92rem;
            color: #bfdbfe;
        }

        .card-body {
            padding: 28px 32px;
        }

        .info-section {
            margin-bottom: 24px;
        }

        .info-section h2 {
            font-size: 1.05rem;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 12px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 6px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .info-label {
            font-weight: 600;
            color: #475569;
        }

        .info-value {
            color: #0f172a;
            font-weight: 500;
        }

        .hobbies-list {
            list-style: none;
            display: grid;
            gap: 8px;
        }

        .hobbies-list li {
            background: #f1f5f9;
            padding: 10px 14px;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
            font-size: 0.95rem;
        }

        .datetime-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 0.92rem;
            color: #1e40af;
        }

        .datetime-box p + p {
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <main class="card">
        <header class="card-header">
            <h1>Personal Information</h1>
            <p>INS3064 · Week 01 · Exercise B</p>
        </header>

        <div class="card-body">
            <!-- Personal details rendered from PHP variables -->
            <section class="info-section">
                <h2>About Me</h2>
                <div class="info-row">
                    <span class="info-label">Full Name</span>
                    <span class="info-value"><?php echo $escape($name); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Student ID</span>
                    <span class="info-value"><?php echo $escape($studentId); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Age</span>
                    <span class="info-value"><?php echo $escape($age); ?> years old</span>
                </div>
            </section>

            <!-- Hobbies array rendered using a foreach loop -->
            <section class="info-section">
                <h2>Hobbies &amp; Interests</h2>
                <ul class="hobbies-list">
                    <?php foreach ($hobbies as $hobby): ?>
                        <li><?php echo $escape($hobby); ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <!-- Dynamic date and time generated by PHP date() -->
            <section class="info-section" style="margin-bottom: 0;">
                <h2>Server Date &amp; Time</h2>
                <div class="datetime-box">
                    <p><strong>Current Date:</strong> <?php echo $escape($currentDate); ?></p>
                    <p><strong>Current Time:</strong> <?php echo $escape($currentTime); ?> (UTC+7)</p>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
