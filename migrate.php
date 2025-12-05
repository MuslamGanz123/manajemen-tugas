<?php
require_once __DIR__ . '/config.php';

try {
    echo "Applying database migrations...\n";

    // Add columns to deskripsi table if they don't exist
    $columns = [
        "ADD COLUMN IF NOT EXISTS deadline DATETIME NULL",
        "ADD COLUMN IF NOT EXISTS priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium'",
        "ADD COLUMN IF NOT EXISTS status ENUM('todo', 'in_progress', 'done') NOT NULL DEFAULT 'todo'",
        "ADD COLUMN IF NOT EXISTS category VARCHAR(50) DEFAULT 'General'"
    ];

    foreach ($columns as $col) {
        try {
            $pdo->exec("ALTER TABLE deskripsi $col");
            echo "Executed: ALTER TABLE deskripsi $col\n";
        } catch (PDOException $e) {
            // Ignore if column already exists or other non-fatal error, but print it
            echo "Notice: " . $e->getMessage() . "\n";
        }
    }

    // Create reminders table
    $pdo->exec("CREATE TABLE IF NOT EXISTS reminders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        task_id INT NOT NULL,
        remind_at DATETIME NOT NULL,
        is_sent TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (task_id) REFERENCES deskripsi(id) ON DELETE CASCADE
    )");
    echo "Created reminders table (if not exists).\n";

    echo "Migration completed successfully.\n";

} catch (PDOException $e) {
    die("Migration failed: " . $e->getMessage() . "\n");
}
?>
