<?php
const CATEGORIES = ['Food', 'Transport', 'Books', 'Utilities', 'Other'];

// Escape output to prevent XSS
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function read_form() {
    $data = [];
    foreach (['title', 'category', 'amount', 'expense_date'] as $key) {
        $data[$key] = trim($_POST[$key] ?? '');
    }
    return $data;
}

// Server-side validation; returns an error message or ''
function validate($d) {
    if ($d['title'] === '') return 'Enter a title.';
    if (mb_strlen($d['title']) > 100) return 'Title must be 100 characters or fewer.';
    if (!in_array($d['category'], CATEGORIES, true)) return 'Choose a category.';
    if (!is_numeric($d['amount']) || $d['amount'] < 0.01 || $d['amount'] > 99999999.99)
        return 'Enter an amount from 0.01 to 99,999,999.99.';
    $date = DateTime::createFromFormat('Y-m-d', $d['expense_date']);
    if (!$date || $date->format('Y-m-d') !== $d['expense_date']) return 'Select a date.';
    return '';
}
