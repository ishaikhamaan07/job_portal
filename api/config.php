<?php
// DB config - update with your credentials
$DB_HOST = '127.0.0.1';
$DB_NAME = 'job_portal';
$DB_USER = 'job_user';
$DB_PASS = 'JobPortal@123'; // change if you used a different password
$DB_PORT = 3306; // change only if your MySQL listens on a different port

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (Exception $e) {
    http_response_code(500);
    echo 'Database connection error: ' . htmlspecialchars($e->getMessage());
    exit;
}
