-- Add missing columns to deskripsi table
ALTER TABLE deskripsi ADD COLUMN IF NOT EXISTS deadline DATETIME NULL;
ALTER TABLE deskripsi ADD COLUMN IF NOT EXISTS priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium';
ALTER TABLE deskripsi ADD COLUMN IF NOT EXISTS status ENUM('todo', 'in_progress', 'done') NOT NULL DEFAULT 'todo';
ALTER TABLE deskripsi ADD COLUMN IF NOT EXISTS category VARCHAR(50) DEFAULT 'General';

-- Create reminders table if not exists
CREATE TABLE IF NOT EXISTS reminders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    remind_at DATETIME NOT NULL,
    is_sent TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (task_id) REFERENCES deskripsi(id) ON DELETE CASCADE
);

-- Create subtasks table if not exists
CREATE TABLE IF NOT EXISTS subtasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    is_completed TINYINT(1) DEFAULT 0,
    position INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (task_id) REFERENCES deskripsi(id) ON DELETE CASCADE
);
