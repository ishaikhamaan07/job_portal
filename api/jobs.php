<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');
$stmt = $pdo->query('SELECT id, title, company, location, posted_at FROM jobs ORDER BY posted_at DESC');
echo json_encode($stmt->fetchAll());
