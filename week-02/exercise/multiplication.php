<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 02 — Exercise B: "Multiplication Table"
 * Date:         2026-09-15
 */

$minFactor = 2;
$max = 9;
$maxMultiplier = 10;

/**
 * Determine if a number is a perfect square (e.g., 4, 9, 16, 25, ...).
 */
function isPerfectSquare(int $number): bool
{
    if ($number < 1) {
        return false;
    }

    $root = (int) sqrt($number);
    return ($root * $root) === $number;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table (2–9) — Week 02 Exercise B</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 32px 20px;
        }

        .container {
            max-width: 1080px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        h1 {
            font-size: 1.65rem;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .subtitle {
            color: #64748b;
            font-size: 0.92rem;
            margin-bottom: 18px;
        }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 18px;
            font-size: 0.88rem;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 12px;
        }

        .swatch {
            width: 14px;
            height: 14px;
            border-radius: 4px;
            display: inline-block;
        }

        .swatch-ten    { background: #fef08a; border: 1px solid #eab308; }
        .swatch-square { background: #ccfbf1; border: 1px solid #14b8a6; }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 10px 8px;
            text-align: center;
            font-size: 0.92rem;
        }

        thead th {
            background: #1e3a8a;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.98rem;
        }

        tbody tr:nth-child(odd) {
            background: #ffffff;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        td.is-multiple-ten {
            background: #fef9c3;
            color: #854d0e;
            font-weight: 700;
        }

        td.is-perfect-square {
            background: #ccfbf1;
            color: #0f766e;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Multiplication Table (<?= $minFactor ?> to <?= $max ?>)</h1>
        <p class="subtitle">INS3064 · Week 02 · Exercise B — Generated with nested <code>for</code> loops</p>

        <!-- Legend for Bonus Highlights -->
        <div class="legend">
            <span class="legend-item">
                <span class="swatch swatch-ten"></span>
                Multiple of 10 (e.g., 10, 20, 30…)
            </span>
            <span class="legend-item">
                <span class="swatch swatch-square"></span>
                Perfect Square (e.g., 4, 9, 16, 25…)
            </span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <?php for ($col = $minFactor; $col <= $max; $col++): ?>
                            <th>Table of <?= $col ?> (<?= $col ?>)</th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($row = 1; $row <= $maxMultiplier; $row++): ?>
                        <tr>
                            <?php for ($col = $minFactor; $col <= $max; $col++): ?>
                                <?php
                                $result = $row * $col;
                                $cellClass = "";

                                if ($result % 10 === 0) {
                                    $cellClass = "is-multiple-ten";
                                } elseif (isPerfectSquare($result)) {
                                    $cellClass = "is-perfect-square";
                                }
                                ?>
                                <td class="<?= $cellClass ?>">
                                    <?= $col ?> &times; <?= $row ?> = <strong><?= $result ?></strong>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
