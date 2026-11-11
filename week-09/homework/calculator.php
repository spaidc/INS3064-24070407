<?php
session_start();
error_reporting(E_ALL);
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 09 — Homework 09: Robust Calculator
 * Date:         2026-11-11
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// ============================================================================
// 1. CUSTOM EXCEPTION CLASSES
// ============================================================================
class DivisionByZeroException extends Exception
{
}

class InvalidOperatorException extends Exception
{
}

class InvalidInputException extends Exception
{
}

// ============================================================================
// 2. LOGGING HELPER
// ============================================================================
const CALC_LOG_FILE = __DIR__ . '/calculator_errors.log';

/**
 * Append caught exception details to calculator_errors.log.
 */
function logCalculatorError(Throwable $exception, string $num1, string $op, string $num2): void
{
    $timestamp = date('Y-m-d H:i:s');
    $type = (new ReflectionClass($exception))->getShortName();
    $message = str_replace(["\r", "\n"], ' ', $exception->getMessage());
    $rawInput = str_replace(["\r", "\n"], ' ', "{$num1} {$op} {$num2}");
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'CLI';

    $logLine = "[{$timestamp}] {$type}: {$message} | Input: \"{$rawInput}\" | IP: {$ip}" . PHP_EOL;
    file_put_contents(CALC_LOG_FILE, $logLine, FILE_APPEND | LOCK_EX);
}

// ============================================================================
// 3. REQUEST & CALCULATION HANDLING
// ============================================================================
if (!isset($_SESSION['calc_history']) || !is_array($_SESSION['calc_history'])) {
    $_SESSION['calc_history'] = [];
}

$allowedOperators = [
    '+'  => '+ (Addition)',
    '-'  => '- (Subtraction)',
    '*'  => '* (Multiplication)',
    '/'  => '/ (Division)',
    '%'  => '% (Modulo)',
    '**' => '** (Exponentiation)',
];

$num1Input = '';
$num2Input = '';
$operatorInput = '+';

$statusType = '';     // 'success' | 'warning' | 'error'
$statusTitle = '';
$statusMessage = '';
$expressionOutput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'calculate';

    if ($action === 'clear_history') {
        $_SESSION['calc_history'] = [];
        $statusType = 'warning';
        $statusTitle = 'History Cleared';
        $statusMessage = 'All saved calculations have been removed from your session.';
    } else {
        $num1Input     = trim((string) ($_POST['num1'] ?? ''));
        $num2Input     = trim((string) ($_POST['num2'] ?? ''));
        $operatorInput = trim((string) ($_POST['operator'] ?? ''));

        try {
            // Step 1: Validate numeric inputs
            if ($num1Input === '' || $num2Input === '') {
                throw new InvalidInputException('Please enter both the first and second numbers before calculating.');
            }
            if (!is_numeric($num1Input) || !is_numeric($num2Input)) {
                throw new InvalidInputException('Non-numeric input detected. Please enter valid integers or decimals (e.g., 12 or 3.5).');
            }

            // Step 2: Validate operator
            if (!array_key_exists($operatorInput, $allowedOperators)) {
                throw new InvalidOperatorException("Unsupported operator '{$operatorInput}'. Choose one of: +, -, *, /, %, **.");
            }

            $a = (float) $num1Input;
            $b = (float) $num2Input;

            // Step 3: Guard against division/modulo by zero
            if (($operatorInput === '/' || $operatorInput === '%') && $b == 0.0) {
                throw new DivisionByZeroException('Division or modulo by zero is undefined. Enter a non-zero second number.');
            }

            // Step 4: Execute calculation
            $rawResult = match ($operatorInput) {
                '+'  => $a + $b,
                '-'  => $a - $b,
                '*'  => $a * $b,
                '/'  => $a / $b,
                '%'  => fmod($a, $b),
                '**' => $a ** $b,
            };

            // Step 5: Detect floating-point overflow or NaN
            if (is_infinite($rawResult) || is_nan($rawResult)) {
                throw new OverflowException('The calculation result exceeds PHP numeric limits (overflow or undefined value).');
            }

            // Format division to 4 decimals; show integers cleanly when exact
            if ($operatorInput === '/') {
                $formattedResult = number_format($rawResult, 4, '.', '');
            } elseif (floor($rawResult) === $rawResult && abs($rawResult) <= PHP_INT_MAX) {
                $formattedResult = (string) (int) $rawResult;
            } else {
                $formattedResult = rtrim(rtrim(number_format($rawResult, 6, '.', ''), '0'), '.');
            }

            $expressionOutput = "{$num1Input} {$operatorInput} {$num2Input} = {$formattedResult}";
            $statusType = 'success';
            $statusTitle = 'Calculation Complete';
            $statusMessage = $expressionOutput;

            // Append to session history
            $_SESSION['calc_history'][] = [
                'expression' => "{$num1Input} {$operatorInput} {$num2Input}",
                'result'     => $formattedResult,
                'timestamp'  => date('Y-m-d H:i:s'),
            ];
        } catch (InvalidInputException $e) {
            logCalculatorError($e, $num1Input, $operatorInput, $num2Input);
            $statusType = 'error';
            $statusTitle = 'Invalid Input';
            $statusMessage = $e->getMessage();
        } catch (InvalidOperatorException $e) {
            logCalculatorError($e, $num1Input, $operatorInput, $num2Input);
            $statusType = 'warning';
            $statusTitle = 'Invalid Operator';
            $statusMessage = $e->getMessage();
        } catch (DivisionByZeroException $e) {
            logCalculatorError($e, $num1Input, $operatorInput, $num2Input);
            $statusType = 'error';
            $statusTitle = 'Math Error (Division by Zero)';
            $statusMessage = $e->getMessage();
        } catch (OverflowException $e) {
            logCalculatorError($e, $num1Input, $operatorInput, $num2Input);
            $statusType = 'error';
            $statusTitle = 'Numeric Overflow';
            $statusMessage = $e->getMessage();
        } catch (Exception $e) {
            logCalculatorError($e, $num1Input, $operatorInput, $num2Input);
            $statusType = 'error';
            $statusTitle = 'Unexpected Error';
            $statusMessage = 'An unexpected error occurred while processing your calculation.';
        }
    }
}

$historyReversed = array_reverse($_SESSION['calc_history']);
$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Robust Calculator — Week 09 Homework 09</title>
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
            max-width: 720px;
            margin: 0 auto;
            display: grid;
            gap: 22px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 26px 28px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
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

        .alert {
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .alert strong {
            display: block;
            margin-bottom: 2px;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #166534;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        .alert-warning {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            color: #92400e;
        }

        .calc-grid {
            display: grid;
            grid-template-columns: 1fr 180px 1fr;
            gap: 14px;
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.88rem;
            color: #334155;
            margin-bottom: 6px;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.96rem;
            background: #ffffff;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 11px 20px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #1e3a8a;
            color: #ffffff;
            flex: 1;
        }

        .btn-primary:hover { background: #1d4ed8; }

        .btn-clear {
            background: #e2e8f0;
            color: #1e293b;
        }

        .btn-clear:hover { background: #cbd5e1; }

        h2 {
            font-size: 1.15rem;
            color: #0f172a;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        tbody tr:nth-child(even) { background: #f8fafc; }

        .empty-note {
            color: #64748b;
            font-size: 0.92rem;
        }

        @media (max-width: 640px) {
            .calc-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <main class="container">
        <section class="card">
            <h1>Robust PHP Calculator</h1>
            <p class="subtitle">INS3064 · Week 09 · Homework 09 — Custom Exceptions, Error Logging &amp; Session History</p>

            <?php if ($statusMessage !== ''): ?>
                <div class="alert alert-<?= $e($statusType) ?>" role="alert">
                    <strong><?= $e($statusTitle) ?></strong>
                    <span><?= $e($statusMessage) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="" novalidate>
                <div class="calc-grid">
                    <div>
                        <label for="num1">First Number</label>
                        <input type="text" id="num1" name="num1" placeholder="e.g., 10" value="<?= $e($num1Input) ?>">
                    </div>

                    <div>
                        <label for="operator">Operator</label>
                        <select id="operator" name="operator">
                            <?php foreach ($allowedOperators as $opKey => $opLabel): ?>
                                <option value="<?= $e($opKey) ?>" <?= $operatorInput === $opKey ? 'selected' : '' ?>>
                                    <?= $e($opLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="num2">Second Number</label>
                        <input type="text" id="num2" name="num2" placeholder="e.g., 3" value="<?= $e($num2Input) ?>">
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" name="action" value="calculate" class="btn btn-primary">Calculate</button>
                    <button type="submit" name="action" value="clear_history" class="btn btn-clear">Clear History</button>
                </div>
            </form>
        </section>

        <section class="card">
            <h2>Session Calculation History (<?= count($historyReversed) ?>)</h2>
            <?php if (empty($historyReversed)): ?>
                <p class="empty-note">No calculations recorded in this session yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Expression</th>
                            <th>Result</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historyReversed as $entry): ?>
                            <tr>
                                <td><code><?= $e($entry['expression']) ?></code></td>
                                <td><strong><?= $e($entry['result']) ?></strong></td>
                                <td><?= $e($entry['timestamp']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
