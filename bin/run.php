<?php

declare(strict_types=1);

/**
 * CLI runner dùng để chạy nhanh tất cả scenario trong buổi live code.
 *
 * Ví dụ:
 * php bin/run.php --level=0 --version=before --customer=member --payment=cash
 * php bin/run.php --level=1 --version=after --payment=credit_card
 * php bin/run.php --level=2 --version=before --customer=student --coupon=SALE50
 *
 * Tham số --type cũ vẫn được giữ để tương thích với các lệnh trước đó.
 */
$options = getopt('', [
    'level:',
    'version:',
    'type::',
    'customer::',
    'payment::',
    'coupon::',
]);

$level = $options['level'] ?? '0';
$version = $options['version'] ?? 'before';
$type = $options['type'] ?? null;
$customer = $options['customer'] ?? $type ?? 'regular';
$payment = $options['payment'] ?? $type ?? 'cash';
$coupon = $options['coupon'] ?? null;

$root = dirname(__DIR__);
$file = "{$root}/level{$level}-{$version}/main.php";

if (!is_file($file)) {
    fwrite(STDERR, "Scenario not found: level={$level}, version={$version}\n");
    exit(1);
}

// Mỗi level nhận bộ tham số khác nhau nên runner chuẩn hóa lại $argv tương ứng.
$argv = match ($level) {
    '0' => $version === 'before'
        ? [$file, $customer, $payment]
        : [$file, $customer],
    '1' => [$file, $payment],
    '2' => $version === 'before'
        ? array_values(array_filter([$file, $customer, $coupon], static fn ($value) => $value !== null))
        : [$file, $customer],
    default => [$file],
};

require $file;
