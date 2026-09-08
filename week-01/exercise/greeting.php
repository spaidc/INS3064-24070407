<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 01 — Exercise C (Bonus): "Time-based Greeting"
 * Date:         2026-09-08
 */

// Ensure the hour matches the local Vietnam timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Retrieve the current hour in 24-hour format (0 to 23) using date("G")
$currentHour = (int) date("G");
$formattedTime = date("H:i:s");
$formattedDate = date("l, d M Y");

// Determine greeting message and bonus background theme based on the hour
if ($currentHour >= 5 && $currentHour <= 11) {
    $greeting = "Good Morning! ☀️";
    $periodLabel = "Morning (05:00 – 11:59)";
    $bgGradient = "linear-gradient(135deg, #fef08a 0%, #fde047 100%)";
    $accentColor = "#ca8a04";
    $cardBg = "rgba(255, 255, 255, 0.94)";
    $textColor = "#1e293b";
    $subTextColor = "#475569";
    $activePeriod = "morning";
} elseif ($currentHour >= 12 && $currentHour <= 17) {
    $greeting = "Good Afternoon! 🌤️";
    $periodLabel = "Afternoon (12:00 – 17:59)";
    $bgGradient = "linear-gradient(135deg, #fed7aa 0%, #fb923c 100%)";
    $accentColor = "#c2410c";
    $cardBg = "rgba(255, 255, 255, 0.94)";
    $textColor = "#1e293b";
    $subTextColor = "#475569";
    $activePeriod = "afternoon";
} elseif ($currentHour >= 18 && $currentHour <= 21) {
    $greeting = "Good Evening! 🌅";
    $periodLabel = "Evening (18:00 – 21:59)";
    $bgGradient = "linear-gradient(135deg, #a855f7 0%, #6b21a8 100%)";
    $accentColor = "#7e22ce";
    $cardBg = "rgba(255, 255, 255, 0.95)";
    $textColor = "#1e293b";
    $subTextColor = "#475569";
    $activePeriod = "evening";
} else {
    $greeting = "Good Night! 🌙";
    $periodLabel = "Night (22:00 – 04:59)";
    $bgGradient = "linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%)";
    $accentColor = "#60a5fa";
    $cardBg = "rgba(15, 23, 42, 0.88)";
    $textColor = "#f8fafc";
    $subTextColor = "#cbd5e1";
    $activePeriod = "night";
}

// Schedule rows for transparent verification of all four branches
$periods = [
    ["key" => "morning", "range" => "05:00 – 11:59", "label" => "Good Morning! ☀️", "theme" => "Yellow"],
    ["key" => "afternoon", "range" => "12:00 – 17:59", "label" => "Good Afternoon! 🌤️", "theme" => "Orange"],
    ["key" => "evening", "range" => "18:00 – 21:59", "label" => "Good Evening! 🌅", "theme" => "Purple"],
    ["key" => "night", "range" => "22:00 – 04:59", "label" => "Good Night! 🌙", "theme" => "Dark Blue"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time-based Greeting</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: <?php echo $bgGradient; ?>;
            color: <?php echo $textColor; ?>;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            transition: background 0.4s ease;
        }

        .greeting-card {
            background: <?php echo $cardBg; ?>;
            width: 100%;
            max-width: 540px;
            border-radius: 18px;
            padding: 36px 32px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.18);
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: <?php echo $accentColor; ?>;
            color: #ffffff;
            margin-bottom: 16px;
        }

        h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
            color: <?php echo $textColor; ?>;
        }

        .time-display {
            font-size: 1.05rem;
            color: <?php echo $subTextColor; ?>;
            margin-bottom: 24px;
        }

        .verification-box {
            background: rgba(148, 163, 184, 0.14);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 22px;
            text-align: left;
            font-size: 0.94rem;
        }

        .verification-box p + p {
            margin-top: 6px;
        }

        .schedule-list {
            list-style: none;
            text-align: left;
            display: grid;
            gap: 8px;
        }

        .schedule-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 0.88rem;
            background: rgba(148, 163, 184, 0.12);
            color: <?php echo $subTextColor; ?>;
        }

        .schedule-list li.is-active {
            border: 2px solid <?php echo $accentColor; ?>;
            font-weight: 700;
            color: <?php echo $textColor; ?>;
        }
    </style>
</head>
<body>
    <main class="greeting-card">
        <span class="badge">INS3064 · Exercise C Bonus</span>

        <!-- Time-based greeting output -->
        <h1><?php echo htmlspecialchars($greeting, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="time-display">
            <?php echo htmlspecialchars($formattedDate, ENT_QUOTES, 'UTF-8'); ?> ·
            <strong><?php echo htmlspecialchars($formattedTime, ENT_QUOTES, 'UTF-8'); ?></strong>
        </p>

        <!-- Verification details showing date("G") and active branch -->
        <section class="verification-box">
            <p><strong>Current Hour (<code>date("G")</code>):</strong> <?php echo $currentHour; ?> (0–23 scale)</p>
            <p><strong>Matched Period:</strong> <?php echo htmlspecialchars($periodLabel, ENT_QUOTES, 'UTF-8'); ?></p>
        </section>

        <!-- Overview of all 4 greeting periods and dynamic background themes -->
        <ul class="schedule-list">
            <?php foreach ($periods as $period): ?>
                <li class="<?php echo $period["key"] === $activePeriod ? "is-active" : ""; ?>">
                    <span><?php echo htmlspecialchars($period["range"], ENT_QUOTES, 'UTF-8'); ?></span>
                    <span><?php echo htmlspecialchars($period["label"], ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars($period["theme"], ENT_QUOTES, 'UTF-8'); ?>)</span>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>
</html>
