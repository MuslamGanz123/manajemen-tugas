<?php
require_once __DIR__ . '/config.php';

try {
    echo "Adding start_time column and admin features...\n\n";
    
    // Add start_time column to deskripsi table
    try {
        $pdo->exec("ALTER TABLE deskripsi ADD COLUMN start_time DATETIME NULL");
        echo "✓ Added column: start_time\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column') !== false) {
            echo "- Column already exists: start_time\n";
        } else {
            throw $e;
        }
    }
    
    echo "\n✓ Migration completed successfully!\n";
    
} catch (PDOException $e) {
    die("Migration failed: " . $e->getMessage() . "\n");
}
?>
