<?php
// Fix database - Add missing columns
$host = '127.0.0.1';
$db = 'manajemen_tugas';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Fixing database...\n\n";
    
    // Check and add columns one by one
    $columns = [
        "deadline DATETIME NULL",
        "priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium'",
        "status ENUM('todo', 'in_progress', 'done') NOT NULL DEFAULT 'todo'",
        "category VARCHAR(50) DEFAULT 'General'"
    ];
    
    foreach ($columns as $col) {
        $colName = explode(' ', $col)[0];
        try {
            // Try to add column
            $pdo->exec("ALTER TABLE deskripsi ADD COLUMN $col");
            echo "✓ Added column: $colName\n";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column') !== false) {
                echo "- Column already exists: $colName\n";
            } else {
                echo "✗ Error adding $colName: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "\n✓ Database fix completed!\n";
    
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage() . "\n");
}
?>
