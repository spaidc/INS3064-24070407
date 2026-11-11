<?php
error_reporting(E_ALL);
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 09 — In-Class Exercises A, B, and C (Bonus)
 * Date:         2026-11-11
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// ============================================================================
// EXERCISE C (BONUS): Reusable File-Based ErrorLogger Class
// ============================================================================
class ErrorLogger
{
    private string $logFile;

    public function __construct(string $logFile = __DIR__ . '/logs/app.log')
    {
        $this->logFile = $logFile;
        $logDir = dirname($this->logFile);

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
    }

    public function info(string $message): void
    {
        $this->write('INFO', $message);
    }

    public function warning(string $message): void
    {
        $this->write('WARNING', $message);
    }

    public function error(string $message): void
    {
        $this->write('ERROR', $message);
    }

    private function write(string $level, string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $cleanMessage = str_replace(["\r", "\n"], ' ', $message);
        $entry = "[{$timestamp}] [{$level}] {$cleanMessage}" . PHP_EOL;
        file_put_contents($this->logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    /**
     * Return the last N log entries (newest last or preserved in chronological order).
     *
     * @return array<int, string>
     */
    public function getRecentLogs(int $limit = 5): array
    {
        if (!file_exists($this->logFile)) {
            return [];
        }

        $lines = file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return [];
        }

        return array_slice($lines, -$limit);
    }
}

// ============================================================================
// EXERCISE B: Custom Exception Classes & UserRegistrationController
// ============================================================================
class ValidationException extends Exception
{
    /** @var array<string, string> */
    private array $errors;

    /**
     * @param array<string, string> $errors
     */
    public function __construct(array $errors, string $message = 'Validation failed.')
    {
        parent::__construct($message);
        $this->errors = $errors;
    }

    /**
     * @return array<string, string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}

class DatabaseException extends Exception
{
    private string $query;

    public function __construct(string $message, string $query = '')
    {
        parent::__construct($message);
        $this->query = $query;
    }

    public function getQuery(): string
    {
        return $this->query;
    }
}

class UserRegistrationController
{
    /**
     * @param array<string, mixed> $data
     * @throws ValidationException
     */
    public function validate(array $data): void
    {
        $errors = [];
        $username = trim((string) ($data['b_username'] ?? ''));
        $email    = trim((string) ($data['b_email'] ?? ''));
        $password = (string) ($data['b_password'] ?? '');

        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (strlen($username) < 3) {
            $errors['username'] = 'Username must be at least 3 characters.';
        }

        if ($email === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    /**
     * @param array<string, mixed> $data
     * @throws DatabaseException
     */
    public function saveToDatabase(array $data): void
    {
        $username = trim((string) ($data['b_username'] ?? ''));
        $simulatedSql = 'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)';

        if (str_starts_with($username, 'db_error_')) {
            throw new DatabaseException(
                "Database connection lost while saving user '{$username}'.",
                $simulatedSql
            );
        }
    }

    /**
     * @param array<string, mixed> $data
     * @throws ValidationException
     * @throws DatabaseException
     */
    public function register(array $data): string
    {
        $this->validate($data);
        $this->saveToDatabase($data);
        $username = trim((string) ($data['b_username'] ?? ''));
        return "Controller registered user '{$username}' successfully.";
    }
}

// ============================================================================
// REQUEST HANDLING FOR EXERCISES A + C AND EXERCISE B
// ============================================================================
$logger = new ErrorLogger(__DIR__ . '/logs/app.log');

// State for Exercise A + C
$exAUsername = '';
$exAEmail = '';
$exASuccess = '';
$exAError = '';
$exAFinallyMsg = '';

// State for Exercise B
$exBUsername = '';
$exBEmail = '';
$exBSuccess = '';
$exBValidationErrors = [];
$exBDbError = '';
$exBDbQuery = '';
$exBGeneralError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['demo_mode'] ?? '';

    if ($mode === 'ex_ac') {
        $exAUsername = trim((string) ($_POST['username'] ?? ''));
        $exAEmail    = trim((string) ($_POST['email'] ?? ''));
        $password    = (string) ($_POST['password'] ?? '');
        $confirmPwd  = (string) ($_POST['confirm_password'] ?? '');

        $logger->info('Processing started for username: ' . ($exAUsername !== '' ? $exAUsername : '(empty)'));

        try {
            if ($exAUsername === '' || $exAEmail === '' || $password === '' || $confirmPwd === '') {
                throw new Exception('All fields are required.');
            }
            if (!filter_var($exAEmail, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Please enter a valid email address.');
            }
            if (strlen($password) < 8) {
                throw new Exception('Password must be at least 8 characters.');
            }
            if ($password !== $confirmPwd) {
                throw new Exception('Passwords do not match.');
            }
            if (strtolower($exAUsername) === 'admin') {
                throw new Exception("Username 'admin' is already taken.");
            }
            if (str_starts_with($exAUsername, 'error_')) {
                throw new Exception('Failed to save user to database.');
            }

            $logger->info("User registered: {$exAUsername}");
            $exASuccess = "Registration succeeded for '{$exAUsername}' ({$exAEmail}).";
        } catch (Exception $e) {
            $exAError = $e->getMessage();
            if (str_starts_with($exAUsername, 'error_')) {
                $logger->error($exAError);
            } else {
                $logger->warning($exAError);
            }
        } finally {
            $exAFinallyMsg = 'Processing attempt completed at ' . date('H:i:s');
        }
    } elseif ($mode === 'ex_b') {
        $exBUsername = trim((string) ($_POST['b_username'] ?? ''));
        $exBEmail    = trim((string) ($_POST['b_email'] ?? ''));

        $controller = new UserRegistrationController();
        try {
            $exBSuccess = $controller->register($_POST);
        } catch (ValidationException $e) {
            $exBValidationErrors = $e->getErrors();
        } catch (DatabaseException $e) {
            $exBDbError = $e->getMessage();
            $exBDbQuery = $e->getQuery();
        } catch (Exception $e) {
            $exBGeneralError = 'Unexpected error: ' . $e->getMessage();
        }
    }
}

$recentLogs = $logger->getRecentLogs(5);
$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error Handling &amp; Debugging — Week 09 Exercise</title>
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
            max-width: 1040px;
            margin: 0 auto;
            display: grid;
            gap: 24px;
        }

        .page-head {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 24px 28px;
        }

        .page-head h1 { font-size: 1.65rem; margin-bottom: 4px; }
        .page-head p  { color: #bfdbfe; font-size: 0.92rem; }

        .grid-two {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));
            gap: 24px;
            align-items: start;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px 26px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .card h2 {
            font-size: 1.2rem;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .card .desc {
            font-size: 0.88rem;
            color: #64748b;
            margin-bottom: 18px;
        }

        .form-group { margin-bottom: 14px; }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.88rem;
            color: #334155;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.94rem;
        }

        .btn {
            width: 100%;
            padding: 11px;
            background: #1e3a8a;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 4px;
        }

        .btn:hover { background: #1d4ed8; }

        .alert {
            border-radius: 10px;
            padding: 13px 16px;
            margin-bottom: 16px;
            font-size: 0.9rem;
        }

        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
        .alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        .alert-finally { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; margin-top: 14px; margin-bottom: 0; }
        .alert-db      { background: #fff7ed; border: 1px solid #fdba74; color: #9a3412; }

        .alert ul { margin-left: 18px; margin-top: 6px; }

        .query-code {
            display: block;
            margin-top: 8px;
            padding: 8px 10px;
            background: #1e293b;
            color: #f8fafc;
            border-radius: 6px;
            font-family: Consolas, monospace;
            font-size: 0.82rem;
            overflow-x: auto;
        }

        .log-list {
            list-style: none;
            display: grid;
            gap: 8px;
            margin-top: 12px;
        }

        .log-item {
            padding: 10px 14px;
            border-radius: 8px;
            font-family: Consolas, monospace;
            font-size: 0.85rem;
            border-left: 4px solid #64748b;
            background: #f8fafc;
        }

        .log-info    { border-left-color: #0284c7; background: #f0f9ff; color: #0c4a6e; }
        .log-warning { border-left-color: #d97706; background: #fffbeb; color: #92400e; }
        .log-error   { border-left-color: #dc2626; background: #fef2f2; color: #991b1b; }

        .hint {
            margin-top: 12px;
            font-size: 0.82rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <main class="container">
        <header class="page-head">
            <h1>Error Handling &amp; Debugging</h1>
            <p>INS3064 · Week 09 · Exercise A (Try-Catch-Finally), Exercise B (Custom Exceptions), &amp; Exercise C (ErrorLogger)</p>
        </header>

        <div class="grid-two">
            <!-- Exercise A + C -->
            <section class="card">
                <h2>Exercise A + C: Safe Form &amp; ErrorLogger</h2>
                <p class="desc">Validates registration inside <code>try-catch-finally</code> and writes leveled entries to <code>logs/app.log</code>.</p>

                <?php if ($exASuccess !== ''): ?>
                    <div class="alert alert-success" role="status"><?= $e($exASuccess) ?></div>
                <?php endif; ?>

                <?php if ($exAError !== ''): ?>
                    <div class="alert alert-error" role="alert"><?= $e($exAError) ?></div>
                <?php endif; ?>

                <form method="post" action="" novalidate>
                    <input type="hidden" name="demo_mode" value="ex_ac">

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Try: admin, error_test, or a valid name" value="<?= $e($exAUsername) ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="student@example.com" value="<?= $e($exAEmail) ?>">
                    </div>

                    <div class="form-group">
                        <label for="password">Password (min 8 chars)</label>
                        <input type="password" id="password" name="password" placeholder="Enter password">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password">
                    </div>

                    <button type="submit" class="btn">Submit (Exercise A + C)</button>
                </form>

                <?php if ($exAFinallyMsg !== ''): ?>
                    <div class="alert alert-finally">
                        <strong>Finally Block:</strong> <?= $e($exAFinallyMsg) ?>
                    </div>
                <?php endif; ?>

                <p class="hint">
                    Test triggers: <code>admin</code> (duplicate) · <code>error_test</code> (DB failure) · password <code>123</code> (length)
                </p>
            </section>

            <!-- Exercise B -->
            <section class="card">
                <h2>Exercise B: Custom Exceptions Controller</h2>
                <p class="desc">Catches <code>ValidationException</code>, <code>DatabaseException</code>, and fallback <code>Exception</code> separately.</p>

                <?php if ($exBSuccess !== ''): ?>
                    <div class="alert alert-success" role="status"><?= $e($exBSuccess) ?></div>
                <?php endif; ?>

                <?php if (!empty($exBValidationErrors)): ?>
                    <div class="alert alert-error" role="alert">
                        <strong>ValidationException Caught:</strong>
                        <ul>
                            <?php foreach ($exBValidationErrors as $field => $msg): ?>
                                <li><strong><?= $e($field) ?>:</strong> <?= $e($msg) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($exBDbError !== ''): ?>
                    <div class="alert alert-db" role="alert">
                        <strong>DatabaseException Caught:</strong> <?= $e($exBDbError) ?>
                        <code class="query-code">Failed SQL: <?= $e($exBDbQuery) ?></code>
                    </div>
                <?php endif; ?>

                <?php if ($exBGeneralError !== ''): ?>
                    <div class="alert alert-error" role="alert"><?= $e($exBGeneralError) ?></div>
                <?php endif; ?>

                <form method="post" action="" novalidate>
                    <input type="hidden" name="demo_mode" value="ex_b">

                    <div class="form-group">
                        <label for="b_username">Username</label>
                        <input type="text" id="b_username" name="b_username" placeholder="Try: db_error_test or valid name" value="<?= $e($exBUsername) ?>">
                    </div>

                    <div class="form-group">
                        <label for="b_email">Email</label>
                        <input type="email" id="b_email" name="b_email" placeholder="student@example.com" value="<?= $e($exBEmail) ?>">
                    </div>

                    <div class="form-group">
                        <label for="b_password">Password (min 8 chars)</label>
                        <input type="password" id="b_password" name="b_password" placeholder="Enter password">
                    </div>

                    <button type="submit" class="btn">Submit (Exercise B)</button>
                </form>

                <p class="hint">
                    Test triggers: empty submit (<code>ValidationException</code>) · <code>db_error_test</code> (<code>DatabaseException</code>)
                </p>
            </section>
        </div>

        <!-- Exercise C Log Display -->
        <section class="card">
            <h2>Recent Application Logs (Last 5 Entries from <code>logs/app.log</code>)</h2>
            <?php if (empty($recentLogs)): ?>
                <p class="desc" style="margin-top: 8px; margin-bottom: 0;">No log entries recorded yet. Submit Exercise A above to generate logs.</p>
            <?php else: ?>
                <ul class="log-list">
                    <?php foreach ($recentLogs as $line): ?>
                        <?php
                        $logClass = 'log-info';
                        if (str_contains($line, '[ERROR]')) {
                            $logClass = 'log-error';
                        } elseif (str_contains($line, '[WARNING]')) {
                            $logClass = 'log-warning';
                        }
                        ?>
                        <li class="log-item <?= $logClass ?>"><?= $e($line) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
