<?php
// test.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

echo "<h2>Database Connection Test</h2>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if($conn) {
        echo "<p style='color: green;'>✓ Database connected successfully!</p>";
        
        // Check if tables exist
        $tables = ['users', 'issues', 'comments', 'issue_status_history'];
        foreach($tables as $table) {
            $result = $conn->query("SHOW TABLES LIKE '$table'");
            if($result->rowCount() > 0) {
                echo "<p style='color: green;'>✓ Table '$table' exists</p>";
            } else {
                echo "<p style='color: red;'>✗ Table '$table' does not exist. Please run database.sql</p>";
            }
        }
    }
} catch(Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>