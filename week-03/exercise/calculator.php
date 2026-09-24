<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 03 — Exercise B: "Calculator Form"
 * Date:         2026-09-24
 */

$num1Input = "";
$num2Input = "";
$operation = "+";
$error = "";
$equation = "";

$allowedOperations = [
    "+" => "+",
    "-" => "−",
    "*" => "×",
    "/" => "÷",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1Input = trim($_POST["num1"] ?? "");
    $num2Input = trim($_POST["num2"] ?? "");
    $operation = $_POST["operator"] ?? "+";

    // Validate numeric inputs and operator
    if ($num1Input === "" || $num2Input === "") {
        $error = "Both Number 1 and Number 2 are required.";
    } elseif (!is_numeric($num1Input) || !is_numeric($num2Input)) {
        $error = "Both inputs must be valid numeric values.";
    } elseif (!array_key_exists($operation, $allowedOperations)) {
        $error = "Please select a valid arithmetic operation.";
    } else {
        $a = (float) $num1Input;
        $b = (float) $num2Input;

        if ($operation === "/" && $b == 0.0) {
            $error = "Cannot divide by zero. Please enter a non-zero second number.";
        } else {
            $result = match ($operation) {
                "+" => $a + $b,
                "-" => $a - $b,
                "*" => $a * $b,
                "/" => $a / $b,
            };

            // Format numbers cleanly (strip unnecessary trailing zeros)
            $formatNum = static function (float $value): string {
                if (floor($value) === $value) {
                    return (string) (int) $value;
                }
                return rtrim(rtrim(number_format($value, 4, '.', ''), '0'), '.');
            };

            $symbol = $allowedOperations[$operation];
            $equation = $formatNum($a) . " {$symbol} " . $formatNum($b) . " = " . $formatNum($result);
        }
    }
}

$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Form — Week 03 Exercise B</title>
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
            max-width: 520px;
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
            margin-bottom: 22px;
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
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.98rem;
            font-family: inherit;
            background: #ffffff;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #0d9488;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.14);
        }

        .btn-calc {
            width: 100%;
            padding: 12px;
            background: #0f766e;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.98rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-calc:hover {
            background: #0d9488;
        }

        .result-box {
            margin-top: 20px;
            padding: 16px 18px;
            border-radius: 10px;
            font-size: 1.1rem;
            text-align: center;
        }

        .result-success {
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            color: #0f766e;
            font-weight: 700;
        }

        .result-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 0.94rem;
            text-align: left;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>PHP Calculator</h1>
        <p class="subtitle">INS3064 · Week 03 · Exercise B — POST Arithmetic &amp; Sticky Dropdown</p>

        <form method="post" action="">
            <div class="form-group">
                <label for="num1">Number 1</label>
                <input type="text" id="num1" name="num1" placeholder="Enter first number" value="<?= $e($num1Input) ?>">
            </div>

            <div class="form-group">
                <label for="operator">Operation</label>
                <select id="operator" name="operator">
                    <?php foreach ($allowedOperations as $opKey => $opLabel): ?>
                        <option value="<?= $e($opKey) ?>" <?= $operation === $opKey ? 'selected' : '' ?>>
                            <?= $e($opLabel) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="num2">Number 2</label>
                <input type="text" id="num2" name="num2" placeholder="Enter second number" value="<?= $e($num2Input) ?>">
            </div>

            <button type="submit" class="btn-calc">Calculate</button>
        </form>

        <?php if ($error !== ""): ?>
            <div class="result-box result-error" role="alert">
                <strong>Error:</strong> <?= $e($error) ?>
            </div>
        <?php elseif ($equation !== ""): ?>
            <div class="result-box result-success" role="status">
                Result: <?= $e($equation) ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
