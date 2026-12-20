<?php
/**
 * Bill Splitter / Party Payment - Core PHP Helper Functions
 * 
 * Provides utility functions for escaping, formatting, and security.
 */

// Strict error reporting for development/production stability
declare(strict_types=1);

/**
 * Escape HTML output to prevent XSS attacks
 * 
 * @param mixed $value
 * @return string
 */
function e(mixed $value): string {
    if ($value === null) {
        return '';
    }
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Format number to Thai Baht currency format
 * 
 * @param float|int|string $amount
 * @param int $decimals
 * @return string
 */
function format_money(float|int|string $amount, int $decimals = 2): string {
    $num = (float)$amount;
    return number_format($num, $decimals, '.', ',');
}

/**
 * Format ISO or Unix timestamp to Thai localized date format
 * 
 * @param string|int|null $dateInput
 * @return string
 */
function format_thai_date(string|int|null $dateInput = null): string {
    if (empty($dateInput)) {
        $timestamp = time();
    } elseif (is_numeric($dateInput)) {
        $timestamp = (int)$dateInput;
    } else {
        $timestamp = strtotime((string)$dateInput) ?: time();
    }

    $thaiMonths = [
        1 => 'ม.ค.', 2 => 'ก.พ.', 3 => 'มี.ค.', 4 => 'เม.ย.',
        5 => 'พ.ค.', 6 => 'มิ.ย.', 7 => 'ก.ค.', 8 => 'ส.ค.',
        9 => 'ก.ย.', 10 => 'ต.ค.', 11 => 'พ.ย.', 12 => 'ธ.ค.'
    ];

    $day = date('j', $timestamp);
    $monthIndex = (int)date('n', $timestamp);
    $year = (int)date('Y', $timestamp) + 543; // Convert to Buddhist Era
    $time = date('H:i', $timestamp);

    $month = $thaiMonths[$monthIndex] ?? '';

    return "{$day} {$month} {$year} {$time} น.";
}

/**
 * Get application metadata
 * 
 * @return array
 */
function get_app_meta(): array {
    return [
        'name' => 'Bill Splitter (ระบบหารค่าอาหาร)',
        'short_name' => 'Bill Splitter',
        'version' => '1.0.0',
        'description' => 'ระบบหารค่าอาหารและคำนวณยอดชำระเงินแบบแบ่งรายคน พร้อมสร้าง QR PromptPay แม่นยำระดับสตางค์',
        'author' => 'Bill Splitter Team'
    ];
}
