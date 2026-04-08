<?php
include 'connection.php';

if ($pdo) {
    echo "Database connection: SUCCESS\n";
    
    // Test if we can query the database
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM user");
        $count = $stmt->fetchColumn();
        echo "User table exists with $count records\n";
    } catch (PDOException $e) {
        echo "Database query failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "Database connection: FAILED\n";
}
?>