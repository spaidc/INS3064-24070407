<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 02 — Exercise C (Bonus): "Prime Numbers"
 * Date:         2026-09-15
 */

/**
 * Determine whether an integer is a prime number.
 */
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }

    $limit = (int) sqrt($n);
    for ($i = 2; $i <= $limit; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }

    return true;
}

// Collect all prime numbers from 1 to 100
$rangeStart = 1;
$rangeEnd = 100;
$primes = [];

for ($num = $rangeStart; $num <= $rangeEnd; $num++) {
    if (isPrime($num)) {
        $primes[] = $num;
    }
}

// Identify twin primes (primes differing by 2 within 1..100) for bonus highlighting
$primeLookup = array_flip($primes);
$twinPairs = [];
$twinPrimesSet = [];

foreach ($primes as $p) {
    if (isset($primeLookup[$p + 2])) {
        $twinPairs[] = "{$p} &amp; " . ($p + 2);
        $twinPrimesSet[$p] = true;
        $twinPrimesSet[$p + 2] = true;
    }
}

$totalPrimes = count($primes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers (1–100) — Week 02 Exercise C</title>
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
            max-width: 680px;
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
            margin-bottom: 20px;
        }

        .stats-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.94rem;
        }

        .twin-legend {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.88rem;
            color: #b91c1c;
            font-weight: 600;
        }

        .twin-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #dc2626;
            display: inline-block;
        }

        /* 5-column grid layout as required */
        .prime-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            margin-bottom: 22px;
        }

        .prime-cell {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            border-radius: 10px;
            padding: 14px 8px;
            text-align: center;
            font-size: 1.15rem;
            font-weight: 700;
        }

        /* Bonus: highlight twin primes in red */
        .prime-cell.is-twin {
            background: #fee2e2;
            border-color: #ef4444;
            color: #dc2626;
        }

        .twin-summary {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 0.9rem;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Prime Numbers from <?= $rangeStart ?> to <?= $rangeEnd ?></h1>
        <p class="subtitle">INS3064 · Week 02 · Exercise C (Bonus) — Reusable <code>isPrime()</code> function</p>

        <div class="stats-bar">
            <span><strong>Total Primes Found:</strong> <?= $totalPrimes ?></span>
            <span class="twin-legend">
                <span class="twin-dot"></span>
                Twin Primes (differ by 2)
            </span>
        </div>

        <!-- 5-column prime grid -->
        <div class="prime-grid">
            <?php foreach ($primes as $prime): ?>
                <?php $isTwin = isset($twinPrimesSet[$prime]); ?>
                <div class="prime-cell <?= $isTwin ? 'is-twin' : '' ?>">
                    <?= $prime ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Twin prime pairs summary -->
        <div class="twin-summary">
            <strong>Twin Prime Pairs (<?= count($twinPairs) ?> pairs):</strong>
            <?= implode(", ", $twinPairs) ?>
        </div>
    </main>
</body>
</html>
