<?php
/**
 * PHP Syntax & Logic Verification Test
 */

echo "--- 1. Testing PHP Syntax Check ---\n";
$files = [
    __DIR__ . '/includes/functions.php',
    __DIR__ . '/includes/header.php',
    __DIR__ . '/includes/footer.php',
    __DIR__ . '/index.php',
    __DIR__ . '/party.php',
    __DIR__ . '/summary.php',
    __DIR__ . '/settings.php'
];

foreach ($files as $file) {
    $output = [];
    $ret = 0;
    exec("php -l \"$file\"", $output, $ret);
    if ($ret === 0) {
        echo "✅ PASS: " . basename($file) . " has no syntax errors.\n";
    } else {
        echo "❌ FAIL: " . basename($file) . " error: " . implode("\n", $output) . "\n";
    }
}

echo "\n--- 2. Testing PHP Helper Functions ---\n";
require_once __DIR__ . '/includes/functions.php';

// Test escaping
$xssTest = '<script>alert("xss")</script>';
$escaped = e($xssTest);
if ($escaped === '&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;') {
    echo "✅ PASS: e() properly sanitizes XSS\n";
} else {
    echo "❌ FAIL: e() result: $escaped\n";
}

// Test money format
$moneyTest = format_money(1234.567);
if ($moneyTest === '1,234.57') {
    echo "✅ PASS: format_money() formats currency correctly ($moneyTest)\n";
} else {
    echo "❌ FAIL: format_money() result: $moneyTest\n";
}

// Test Thai date
$thaiDate = format_thai_date('2026-09-01 19:30:00');
echo "ℹ️ Thai Date output: $thaiDate\n";
if (strpos($thaiDate, 'ก.ย.') !== false && strpos($thaiDate, '2569') !== false) {
    echo "✅ PASS: format_thai_date() returns Buddhist Era date with Thai month\n";
} else {
    echo "❌ FAIL: format_thai_date() format issue: $thaiDate\n";
}

echo "\nAll PHP verification checks completed!\n";
