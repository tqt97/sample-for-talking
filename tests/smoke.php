<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$commands = [
    "php {$root}/level0-before/main.php regular cash",
    "php {$root}/level0-after/main.php member",
    "php {$root}/level1-before/main.php credit_card",
    "php {$root}/level1-after/main.php bank_transfer",
    "php {$root}/level2-before/main.php student SALE50",
    "php {$root}/level2-after/main.php vip",
];

foreach ($commands as $command) {
    exec($command . ' 2>&1', $output, $exitCode);
    if ($exitCode !== 0) {
        fwrite(STDERR, "FAILED: {$command}\n" . implode("\n", $output) . "\n");
        exit(1);
    }
    echo "PASS: {$command}\n";
    $output = [];
}

echo "All smoke tests passed.\n";
