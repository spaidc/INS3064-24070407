<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 02 — Exercise A: "BMI Calculator"
 * Date:         2026-09-15
 */

// Primary test subject variables
$height = 1.72; // meters
$weight = 65.0; // kilograms

/**
 * Calculate Body Mass Index rounded to 2 decimal places.
 */
function calculateBmi(float $weightKg, float $heightM): float
{
    if ($heightM <= 0) {
        return 0.0;
    }

    return round($weightKg / ($heightM ** 2), 2);
}

/**
 * Classify a BMI value into its standard health category using if/elseif/else.
 *
 * @return array{label: string, badgeClass: string}
 */
function classifyBmi(float $bmi): array
{
    if ($bmi < 18.5) {
        return ["label" => "Underweight", "badgeClass" => "cat-underweight"];
    } elseif ($bmi < 25.0) {
        return ["label" => "Normal weight", "badgeClass" => "cat-normal"];
    } elseif ($bmi < 30.0) {
        return ["label" => "Overweight", "badgeClass" => "cat-overweight"];
    } else {
        return ["label" => "Obese", "badgeClass" => "cat-obese"];
    }
}

// Compute primary BMI result
$bmi = calculateBmi($weight, $height);
$classification = classifyBmi($bmi);

// Bonus: multiple test cases covering all four BMI categories
$testCases = [
    ["label" => "Case 1 (Underweight)",   "height" => 1.75, "weight" => 52.0],
    ["label" => "Case 2 (Normal weight)", "height" => 1.72, "weight" => 65.0],
    ["label" => "Case 3 (Overweight)",    "height" => 1.70, "weight" => 78.0],
    ["label" => "Case 4 (Obese)",         "height" => 1.65, "weight" => 88.0],
];

$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator — Week 02 Exercise A</title>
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
            max-width: 760px;
            margin: 0 auto;
            display: grid;
            gap: 24px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 26px 28px;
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
            margin-bottom: 20px;
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 14px;
        }

        .metric {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 16px;
        }

        .metric-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 600;
        }

        .metric-value {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 4px;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-top: 6px;
        }

        .cat-underweight { background: #dbeafe; color: #1d4ed8; }
        .cat-normal      { background: #dcfce7; color: #15803d; }
        .cat-overweight  { background: #fef3c7; color: #b45309; }
        .cat-obese       { background: #fee2e2; color: #b91c1c; }

        h2 {
            font-size: 1.15rem;
            color: #0f172a;
            margin-bottom: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.94rem;
        }

        th, td {
            padding: 11px 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
    </style>
</head>
<body>
    <main class="container">
        <section class="card">
            <h1>Body Mass Index (BMI) Calculator</h1>
            <p class="subtitle">INS3064 · Week 02 · Exercise A — Formula: <code>BMI = weight (kg) / (height (m))²</code></p>

            <div class="result-grid">
                <div class="metric">
                    <div class="metric-label">Height</div>
                    <div class="metric-value"><?= $e(number_format($height, 2)) ?> m</div>
                </div>
                <div class="metric">
                    <div class="metric-label">Weight</div>
                    <div class="metric-value"><?= $e(number_format($weight, 1)) ?> kg</div>
                </div>
                <div class="metric">
                    <div class="metric-label">Calculated BMI</div>
                    <div class="metric-value"><?= $e(number_format($bmi, 2)) ?></div>
                </div>
                <div class="metric">
                    <div class="metric-label">Category</div>
                    <div>
                        <span class="badge <?= $e($classification["badgeClass"]) ?>">
                            <?= $e($classification["label"]) ?>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bonus: Test Cases Table -->
        <section class="card">
            <h2>Bonus: Multi-Case Verification Table</h2>
            <table>
                <thead>
                    <tr>
                        <th>Test Case</th>
                        <th>Height (m)</th>
                        <th>Weight (kg)</th>
                        <th>BMI</th>
                        <th>Category</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testCases as $case): ?>
                        <?php
                        $caseBmi = calculateBmi($case["weight"], $case["height"]);
                        $caseClass = classifyBmi($caseBmi);
                        ?>
                        <tr>
                            <td><?= $e($case["label"]) ?></td>
                            <td><?= $e(number_format($case["height"], 2)) ?></td>
                            <td><?= $e(number_format($case["weight"], 1)) ?></td>
                            <td><strong><?= $e(number_format($caseBmi, 2)) ?></strong></td>
                            <td>
                                <span class="badge <?= $e($caseClass["badgeClass"]) ?>">
                                    <?= $e($caseClass["label"]) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
