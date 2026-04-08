<?php
// Database Connection Test Script
// This script tests the MySQL connection and provides detailed error information

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== Database Connection Test ===\n\n";

// Database credentials
$dsn = 'mysql:host=localhost;dbname=expenseman';
$user = 'root';
$pass = '';

echo "1. Testing MySQL connection...\n";
echo "   Host: localhost\n";
echo "   Database: expenseman\n";
echo "   User: root\n\n";

try {
    // Try to connect
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ SUCCESS: Connected to database successfully!\n\n";
    
    // Test if tables exist
    echo "2. Checking database tables...\n";
    $tables = ['user', 'budget', 'expense', 'income', 'accounts', 'savings', 'banks', 'categories', 'transactions'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM `$table`");
            $count = $stmt->fetchColumn();
            echo "   ✓ Table '$table' exists (rows: $count)\n";
        } catch (PDOException $e) {
            echo "   ✗ Table '$table' NOT FOUND or error: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n3. Testing demo user...\n";
    try {
        $stmt = $pdo->query("SELECT Email, Full_Name FROM user WHERE Email = 'mahasiswa@demo.com'");
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            echo "   ✓ Demo user found: {$user['Full_Name']} ({$user['Email']})\n";
        } else {
            echo "   ✗ Demo user NOT FOUND\n";
        }
    } catch (PDOException $e) {
        echo "   ✗ Error checking user: " . $e->getMessage() . "\n";
    }
    
    echo "\n=== TEST COMPLETED SUCCESSFULLY ===\n";
    
} catch(PDOException $e) {
    echo "✗ CONNECTION FAILED!\n\n";
    echo "Error Details:\n";
    echo "   Code: " . $e->getCode() . "\n";
    echo "   Message: " . $e->getMessage() . "\n\n";
    
    echo "Common Solutions:\n";
    echo "   1. Make sure XAMPP MySQL service is running\n";
    echo "   2. Check if database 'expenseman' exists in phpMyAdmin\n";
    echo "   3. Import the SQL file: DATABASE FILE/expenseman.sql\n";
    echo "   4. Verify MySQL credentials (default: root with no password)\n";
    
    echo "\n=== TEST FAILED ===\n";
}
?>
