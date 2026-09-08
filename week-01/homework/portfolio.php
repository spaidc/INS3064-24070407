<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 01 — Homework 01: Personal Portfolio
 * Date:         2026-09-08
 */

// Set local timezone so the dynamic "Last updated" timestamp is accurate
date_default_timezone_set('Asia/Ho_Chi_Minh');

// ============================================================================
// 1. PERSONAL DATA VARIABLES (Single Source of Truth)
// ============================================================================
$fullName     = "Giang Anh Tu";
$studentId    = "24070407";
$classCode    = "INS306402";
$university   = "VNU International School (VNU-IS)";
$major        = "Multimedia Design & Web Development";
$location     = "Hanoi, Vietnam";
$githubHandle = "spaidc";
$githubUrl    = "https://github.com/spaidc/INS3064-24070407";
$initials     = "GT";

$bio = "I am an undergraduate student passionate about building clean, accessible, and data-driven web applications. Currently exploring full-stack fundamentals in INS3064, I enjoy turning structured ideas into responsive interfaces backed by PHP and relational databases. My goal is to bridge thoughtful visual design with reliable server-side engineering.";

// String concatenation (Place 1) & variable interpolation (Place 2 & 3)
$pageTitle    = $fullName . " (" . $studentId . ") — Personal Portfolio";
$identityTag  = "Student ID: {$studentId} · Class: {$classCode}";
$headlineNote = "Studying {$major} at " . $university;

// Education history (at least 2 entries required)
$educationHistory = [
    [
        "period"      => "2024 – Present",
        "institution" => "VNU International School (VNU-IS)",
        "program"     => "Bachelor Program — Information Technology & Digital Systems",
        "details"     => "Focused on web development, database design, multimedia systems, and software engineering principles."
    ],
    [
        "period"      => "2021 – 2024",
        "institution" => "High School for Natural Sciences & Informatics Track",
        "program"     => "Upper Secondary Diploma",
        "details"     => "Built foundational problem-solving skills in algorithms, mathematics, and introductory web markup."
    ]
];

// Technical skills (at least 4 entries with self-assessed proficiency levels)
$technicalSkills = [
    [
        "name"  => "HTML5 & Semantic Markup",
        "level" => "Intermediate",
        "score" => 80
    ],
    [
        "name"  => "CSS3 & Responsive Layout",
        "level" => "Intermediate",
        "score" => 75
    ],
    [
        "name"  => "PHP 8 Server-Side Scripting",
        "level" => "Beginner",
        "score" => 55
    ],
    [
        "name"  => "MySQL & Relational Databases",
        "level" => "Beginner",
        "score" => 50
    ],
    [
        "name"  => "Git & GitHub Version Control",
        "level" => "Intermediate",
        "score" => 70
    ],
    [
        "name"  => "UI Prototyping & Multimedia Design",
        "level" => "Intermediate",
        "score" => 72
    ]
];

// Hobbies and interests (at least 3 entries required)
$hobbies = [
    [
        "icon"  => "💻",
        "title" => "Web UI Experimentation",
        "desc"  => "Designing minimal card layouts, micro-interactions, and clean typography without heavy frameworks."
    ],
    [
        "icon"  => "📷",
        "title" => "Street & Digital Photography",
        "desc"  => "Capturing urban lighting, geometry, and color palettes that inspire web themes."
    ],
    [
        "icon"  => "📚",
        "title" => "Reading Tech Documentation",
        "desc"  => "Following PHP, SQL, and modern web security best practices."
    ],
    [
        "icon"  => "🎧",
        "title" => "Music & Focus Playlists",
        "desc"  => "Curating instrumental and lo-fi playlists for deep coding sessions."
    ]
];

// Creative bonus section: INS3064 Semester Learning Milestones
$learningGoals = [
    "Master PHP fundamentals, forms, sessions, and OOP/MVC architecture.",
    "Design normalized MySQL schemas (3NF) and write analytical SQL queries.",
    "Apply defense-in-depth web security (PDO prepared statements, CSRF, XSS escaping)."
];

// Dynamic "Last updated" timestamp in the required 'd M Y, H:i' format
$lastUpdated = date('d M Y, H:i');
$currentYear = date('Y');

// Output escaping helper to prevent XSS
$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?></title>
    <style>
        /* ================================================================
           Custom Embedded Stylesheet (No external CSS frameworks used)
           ================================================================ */
        :root {
            --bg-page: #f1f5f9;
            --bg-card: #ffffff;
            --bg-subtle: #f8fafc;
            --primary: #0f172a;
            --accent: #0d9488;
            --accent-dark: #0f766e;
            --accent-soft: #ccfbf1;
            --indigo: #3730a3;
            --text-main: #1e293b;
            --text-muted: #475569;
            --border: #e2e8f0;
            --shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            line-height: 1.65;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header / Hero Banner */
        .site-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #115e59 100%);
            color: #ffffff;
            padding: 20px 24px 48px;
        }

        .container {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
        }

        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 28px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            margin-bottom: 32px;
        }

        .brand-mark {
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.04em;
            color: #99f6e4;
        }

        .nav-links {
            display: flex;
            gap: 18px;
            list-style: none;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: #5eead4;
        }

        .hero {
            display: flex;
            align-items: center;
            gap: 28px;
            flex-wrap: wrap;
        }

        /* Profile Photo Placeholder */
        .avatar-placeholder {
            width: 124px;
            height: 124px;
            border-radius: 50%;
            background: linear-gradient(145deg, #14b8a6, #0f766e);
            border: 4px solid rgba(255, 255, 255, 0.25);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
            position: relative;
        }

        .avatar-initials {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            color: #ffffff;
            line-height: 1;
        }

        .avatar-caption {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #ccfbf1;
            margin-top: 6px;
        }

        .hero-content {
            flex: 1;
            min-width: 260px;
        }

        .id-pill {
            display: inline-block;
            background: rgba(20, 184, 166, 0.2);
            border: 1px solid rgba(94, 234, 212, 0.4);
            color: #99f6e4;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .hero-content h1 {
            font-size: 2.25rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .hero-subtitle {
            font-size: 1.05rem;
            color: #cbd5e1;
            margin-bottom: 12px;
        }

        .hero-meta {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            font-size: 0.9rem;
            color: #e2e8f0;
        }

        .hero-meta a {
            color: #5eead4;
            text-decoration: none;
        }

        .hero-meta a:hover {
            text-decoration: underline;
        }

        /* Main Content Grid */
        .main-content {
            flex: 1;
            padding: 32px 24px 48px;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 26px 28px;
            box-shadow: var(--shadow);
        }

        .col-span-12 { grid-column: span 12; }
        .col-span-7  { grid-column: span 7; }
        .col-span-5  { grid-column: span 5; }
        .col-span-6  { grid-column: span 6; }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--bg-page);
        }

        .section-title .icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--accent-soft);
            font-size: 1rem;
        }

        .bio-text {
            color: var(--text-muted);
            font-size: 1rem;
        }

        /* Education Timeline */
        .timeline {
            display: grid;
            gap: 16px;
        }

        .timeline-item {
            background: var(--bg-subtle);
            border: 1px solid var(--border);
            border-left: 4px solid var(--accent);
            border-radius: 10px;
            padding: 14px 18px;
        }

        .timeline-period {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--accent-dark);
            margin-bottom: 4px;
        }

        .timeline-item h3 {
            font-size: 1.02rem;
            color: var(--primary);
            margin-bottom: 2px;
        }

        .timeline-program {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--indigo);
            margin-bottom: 6px;
        }

        .timeline-item p:last-child {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* Skills List */
        .skills-list {
            display: grid;
            gap: 14px;
        }

        .skill-item {
            display: grid;
            gap: 6px;
        }

        .skill-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .skill-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--primary);
        }

        .skill-badge {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 2px 10px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .level-intermediate {
            background: #e0e7ff;
            color: #3730a3;
        }

        .level-beginner {
            background: #fef3c7;
            color: #92400e;
        }

        .level-advanced {
            background: #d1fae5;
            color: #065f46;
        }

        .skill-track {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .skill-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent), #0284c7);
            border-radius: 999px;
        }

        /* Hobbies Grid */
        .hobbies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
        }

        .hobby-card {
            background: var(--bg-subtle);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .hobby-card:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
        }

        .hobby-icon {
            font-size: 1.5rem;
            margin-bottom: 6px;
            display: block;
        }

        .hobby-card h3 {
            font-size: 0.96rem;
            color: var(--primary);
            margin-bottom: 4px;
        }

        .hobby-card p {
            font-size: 0.87rem;
            color: var(--text-muted);
        }

        /* Learning Goals */
        .goals-list {
            list-style: none;
            display: grid;
            gap: 10px;
        }

        .goals-list li {
            position: relative;
            padding: 10px 14px 10px 36px;
            background: var(--bg-subtle);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 0.92rem;
            color: var(--text-main);
        }

        .goals-list li::before {
            content: "✓";
            position: absolute;
            left: 12px;
            top: 10px;
            font-weight: 800;
            color: var(--accent-dark);
        }

        /* Footer */
        .site-footer {
            background: #0f172a;
            color: #cbd5e1;
            padding: 22px 24px;
            font-size: 0.88rem;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .last-updated {
            color: #99f6e4;
            font-weight: 600;
        }

        /* Responsive Breakpoint */
        @media (max-width: 820px) {
            .col-span-7,
            .col-span-5,
            .col-span-6 {
                grid-column: span 12;
            }

            .hero-content h1 {
                font-size: 1.85rem;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <nav class="top-nav" aria-label="Portfolio sections">
                <span class="brand-mark">INS3064 · WEEK 01 PORTFOLIO</span>
                <ul class="nav-links">
                    <li><a href="#about">About</a></li>
                    <li><a href="#education">Education</a></li>
                    <li><a href="#skills">Skills</a></li>
                    <li><a href="#hobbies">Hobbies</a></li>
                    <li><a href="#goals">Goals</a></li>
                </ul>
            </nav>

            <div class="hero">
                <div class="avatar-placeholder" role="img" aria-label="<?= $e('Profile photo placeholder for ' . $fullName) ?>">
                    <span class="avatar-initials"><?= $e($initials) ?></span>
                    <span class="avatar-caption">Photo Placeholder</span>
                </div>

                <div class="hero-content">
                    <span class="id-pill"><?= $e($identityTag) ?></span>
                    <h1><?= $e($fullName) ?></h1>
                    <p class="hero-subtitle"><?= $e($headlineNote) ?></p>
                    <div class="hero-meta">
                        <span>📍 <?= $e($location) ?></span>
                        <span>🔗 <a href="<?= $e($githubUrl) ?>" target="_blank" rel="noopener noreferrer">github.com/<?= $e($githubHandle) ?></a></span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container portfolio-grid">
            <!-- About / Biography Section -->
            <section id="about" class="card col-span-12">
                <h2 class="section-title">
                    <span class="icon" aria-hidden="true">👤</span>
                    About Me
                </h2>
                <p class="bio-text"><?= $e($bio) ?></p>
            </section>

            <!-- Education History Section (≥ 2 entries) -->
            <section id="education" class="card col-span-7">
                <h2 class="section-title">
                    <span class="icon" aria-hidden="true">🎓</span>
                    Education History
                </h2>
                <div class="timeline">
                    <?php foreach ($educationHistory as $edu): ?>
                        <article class="timeline-item">
                            <span class="timeline-period"><?= $e($edu["period"]) ?></span>
                            <h3><?= $e($edu["institution"]) ?></h3>
                            <p class="timeline-program"><?= $e($edu["program"]) ?></p>
                            <p><?= $e($edu["details"]) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Technical Skills Section (≥ 4 entries with proficiency levels) -->
            <section id="skills" class="card col-span-5">
                <h2 class="section-title">
                    <span class="icon" aria-hidden="true">🛠️</span>
                    Technical Skills
                </h2>
                <div class="skills-list">
                    <?php foreach ($technicalSkills as $skill): ?>
                        <?php
                        $levelClass = "level-" . strtolower($skill["level"]);
                        $scoreWidth = max(0, min(100, (int) $skill["score"]));
                        ?>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name"><?= $e($skill["name"]) ?></span>
                                <span class="skill-badge <?= $e($levelClass) ?>"><?= $e($skill["level"]) ?></span>
                            </div>
                            <div class="skill-track" aria-label="<?= $e($skill["name"] . ' proficiency: ' . $skill["level"]) ?>">
                                <div class="skill-fill" style="width: <?= $scoreWidth ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Hobbies & Interests Section (≥ 3 entries) -->
            <section id="hobbies" class="card col-span-7">
                <h2 class="section-title">
                    <span class="icon" aria-hidden="true">✨</span>
                    Hobbies &amp; Interests
                </h2>
                <div class="hobbies-grid">
                    <?php foreach ($hobbies as $hobby): ?>
                        <div class="hobby-card">
                            <span class="hobby-icon" aria-hidden="true"><?= $hobby["icon"] ?></span>
                            <h3><?= $e($hobby["title"]) ?></h3>
                            <p><?= $e($hobby["desc"]) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Creative Bonus Section: Semester Learning Goals -->
            <section id="goals" class="card col-span-5">
                <h2 class="section-title">
                    <span class="icon" aria-hidden="true">🎯</span>
                    INS3064 Learning Goals
                </h2>
                <ul class="goals-list">
                    <?php foreach ($learningGoals as $goal): ?>
                        <li><?= $e($goal) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>&copy; <?= $e($currentYear) ?> <?= $e($fullName) ?> (<?= $e($studentId) ?>) · Built with PHP &amp; Custom CSS</p>
            <p class="last-updated">Last updated: <?= $e($lastUpdated) ?></p>
        </div>
    </footer>
</body>
</html>
