<?php
// Quick DB connection test file - remove after testing
require_once __DIR__ . '/api/config.php';

try {
    echo "<strong>Connected OK — tables in job_portal:</strong><br>";
    $stmt = $pdo->query("SHOW TABLES");
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        echo htmlspecialchars($row[0]) . "<br>";
    }
} catch (Exception $e) {
    echo "Test failed: " . htmlspecialchars($e->getMessage());
}
