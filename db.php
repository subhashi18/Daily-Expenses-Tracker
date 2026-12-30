<?php
// Default XAMPP login: user "root", empty password
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost', 'root', '', 'expense_tracker_db');
$conn->set_charset('utf8mb4');
