<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 02 — Homework 02: Student Grade Calculator
 * Date:         2026-09-15
 */

// ============================================================================
// 1. STUDENT SCORE DATA (Associative + Indexed Arrays, Including Edge Cases)
// ============================================================================
$students = [
    [
        "name"   => "Nguyen Minh Anh",
        "scores" => [88, 92, 85, 95], // Average = 90.0 (exact boundary for Grade A)
        "note"   => "Boundary 90.0"
    ],
    [
        "name"   => "Tran Hoang Nam",
        "scores" => [70, 65, 80, 72], // Average = 71.8 (Grade C)
        "note"   => ""
    ],
    [
        "name"   => "Le Thu Ha",
        "scores" => [82, 85, 81, 84], // Average = 83.0 (Grade B)
        "note"   => ""
    ],
    [
        "name"   => "Pham Gia Bao",
        "scores" => [62, 68, 59, 63], // Average = 63.0 (Grade D)
        "note"   => ""
    ],
    [
        "name"   => "Hoang Khanh Linh",
        "scores" => [100, 100, 100, 100], // Edge case: perfect 100 on all tests
        "note"   => "All 100s"
    ],
    [
        "name"   => "Vo Quoc Huy",
        "scores" => [75, 75, 75, 75], // Edge case: all identical scores
        "note"   => "Identical scores"
    ],
    [
        "name"   => "Do Thanh Tung",
        "scores" => [0, 0, 0, 0], // Edge case: score of 0 on all tests
        "note"   => "All 0s"
    ]
];

// ============================================================================
// 2. CUSTOM FUNCTIONS
// ============================================================================

/**
 * Calculate the arithmetic average of an indexed score array using a for loop,
 * rounded to 1 decimal place.
 *
 * @param array<int, int|float> $scores
 */
function calculateAverage(array $scores): float
{
    $count = count($scores);
    if ($count === 0) {
        return 0.0;
    }

    $total = 0.0;
    for ($i = 0; $i < $count; $i++) {
        $total += $scores[$i];
    }

    return round($total / $count, 1);
}

/**
 * Assign a letter grade based on the numeric average using if/elseif/else.
 */
function assignGrade(float $average): string
{
    if ($average >= 90.0) {
        return "A";
    } elseif ($average >= 80.0) {
        return "B";
    } elseif ($average >= 70.0) {
        return "C";
    } elseif ($average >= 60.0) {
        return "D";
    } else {
        return "F";
    }
}

/**
 * Map a letter grade to its corresponding CSS badge class.
 */
function getGradeBadgeClass(string $grade): string
{
    return match ($grade) {
        "A"     => "grade-a",
        "B"     => "grade-b",
        "C"     => "grade-c",
        "D"     => "grade-d",
        default => "grade-f",
    };
}

// ============================================================================
// 3. PROCESS & SORT STUDENT RESULTS
// ============================================================================
$results = [];
$gradeDistribution = ["A" => 0, "B" => 0, "C" => 0, "D" => 0, "F" => 0];
$classAverageSum = 0.0;

foreach ($students as $student) {
    $scores = $student["scores"];
    $average = calculateAverage($scores);
    $highest = count($scores) > 0 ? max($scores) : 0;
    $lowest  = count($scores) > 0 ? min($scores) : 0;
    $grade   = assignGrade($average);

    $gradeDistribution[$grade]++;
    $classAverageSum += $average;

    $results[] = [
        "name"    => $student["name"],
        "scores"  => $scores,
        "average" => $average,
        "highest" => $highest,
        "lowest"  => $lowest,
        "grade"   => $grade,
        "note"    => $student["note"]
    ];
}

// Sort descending by average score (tie-break alphabetically by student name)
usort($results, static function (array $a, array $b): int {
    if ($b["average"] === $a["average"]) {
        return strcmp($a["name"], $b["name"]);
    }
    return $b["average"] <=> $a["average"];
});

$totalStudents = count($results);
$classAverage = $totalStudents > 0 ? round($classAverageSum / $totalStudents, 1) : 0.0;
$topAverage = $totalStudents > 0 ? $results[0]["average"] : 0.0;

$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator — Week 02 Homework 02</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 32px 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 1020px;
            margin: 0 auto;
            display: grid;
            gap: 22px;
        }

        .header-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 26px 30px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14);
        }

        .header-card h1 {
            font-size: 1.75rem;
            margin-bottom: 4px;
        }

        .header-card p {
            color: #bfdbfe;
            font-size: 0.94rem;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        .stat-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 700;
        }

        .stat-value {
            font-size: 1.55rem;
            font-weight: 800;
            color: #0f172a;
            margin-top: 4px;
        }

        .dist-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 8px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px 26px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .table-card h2 {
            font-size: 1.15rem;
            color: #0f172a;
            margin-bottom: 14px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 0.94rem;
        }

        thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:hover {
            background: #eff6ff;
        }

        .num-col {
            text-align: center;
            font-variant-numeric: tabular-nums;
        }

        .rank-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #0f172a;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .rank-1 {
            background: #fef08a;
            color: #854d0e;
        }

        .edge-tag {
            display: inline-block;
            margin-left: 8px;
            padding: 2px 8px;
            border-radius: 999px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .grade-badge {
            display: inline-block;
            min-width: 34px;
            text-align: center;
            padding: 4px 10px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 0.9rem;
        }

        .grade-a { background: #dcfce7; color: #15803d; }
        .grade-b { background: #dbeafe; color: #1d4ed8; }
        .grade-c { background: #fef3c7; color: #b45309; }
        .grade-d { background: #ffedd5; color: #c2410c; }
        .grade-f { background: #fee2e2; color: #b91c1c; }

        .scale-note {
            margin-top: 16px;
            font-size: 0.85rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <main class="container">
        <header class="header-card">
            <h1>Student Grade Calculator</h1>
            <p>INS3064 · Week 02 · Homework 02 — Giang Anh Tu (24070407)</p>
        </header>

        <!-- Summary Statistics -->
        <section class="summary-grid" aria-label="Class summary statistics">
            <div class="stat-card">
                <div class="stat-label">Total Students</div>
                <div class="stat-value"><?= $e($totalStudents) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Class Average</div>
                <div class="stat-value"><?= $e(number_format($classAverage, 1)) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Highest Average</div>
                <div class="stat-value"><?= $e(number_format($topAverage, 1)) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Grade Distribution</div>
                <div class="dist-row">
                    <?php foreach ($gradeDistribution as $letter => $count): ?>
                        <span class="grade-badge <?= $e(getGradeBadgeClass($letter)) ?>">
                            <?= $e($letter) ?>: <?= $e($count) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Ranked Results Table -->
        <section class="table-card">
            <h2>Ranked Student Performance (Sorted by Average Descending)</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th class="num-col">Rank</th>
                            <th>Name</th>
                            <th>Scores</th>
                            <th class="num-col">Average</th>
                            <th class="num-col">Highest</th>
                            <th class="num-col">Lowest</th>
                            <th class="num-col">Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $index => $student): ?>
                            <?php
                            $rank = $index + 1;
                            $badgeClass = getGradeBadgeClass($student["grade"]);
                            ?>
                            <tr>
                                <td class="num-col">
                                    <span class="rank-pill <?= $rank === 1 ? 'rank-1' : '' ?>">
                                        <?= $e($rank) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?= $e($student["name"]) ?></strong>
                                    <?php if ($student["note"] !== ""): ?>
                                        <span class="edge-tag"><?= $e($student["note"]) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $e(implode(", ", $student["scores"])) ?></td>
                                <td class="num-col"><strong><?= $e(number_format($student["average"], 1)) ?></strong></td>
                                <td class="num-col"><?= $e($student["highest"]) ?></td>
                                <td class="num-col"><?= $e($student["lowest"]) ?></td>
                                <td class="num-col">
                                    <span class="grade-badge <?= $e($badgeClass) ?>">
                                        <?= $e($student["grade"]) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="scale-note">
                <strong>Grading Scale:</strong> A (90–100) · B (80–89) · C (70–79) · D (60–69) · F (&lt; 60)
            </p>
        </section>
    </main>
</body>
</html>
