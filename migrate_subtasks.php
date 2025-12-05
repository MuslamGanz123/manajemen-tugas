<?php
require_once __DIR__ . '/config.php';

try {
    echo "Applying database migrations for subtasks...\n";

    // Create subtasks table
    $pdo->exec("CREATE TABLE IF NOT EXISTS subtasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        task_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        is_completed TINYINT(1) DEFAULT 0,
        position INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (task_id) REFERENCES deskripsi(id) ON DELETE CASCADE
    )");
    echo "Created subtasks table (if not exists).\n";

    echo "Subtasks migration completed successfully.\n";

} catch (PDOException $e) {
    die("Migration failed: " . $e->getMessage() . "\n");
}
?>
