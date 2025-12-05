<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_role('admin');

$backupDir = __DIR__ . '/../backups/';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

if (isset($_POST['create_backup'])) {
    $backupFile = $backupDir . 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Get all tables
    $tables = [];
    $stmt = $pdo->query("SHOW TABLES");
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        $tables[] = $row[0];
    }
    
    $output = "";
    foreach ($tables as $table) {
        // Drop table
        $output .= "DROP TABLE IF EXISTS `$table`;\n";
        
        // Create table
        $stmt = $pdo->query("SHOW CREATE TABLE `$table`");
        $row = $stmt->fetch(PDO::FETCH_NUM);
        $output .= $row[1] . ";\n\n";
        
        // Insert data
        $stmt = $pdo->query("SELECT * FROM `$table`");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $output .= "INSERT INTO `$table` VALUES(";
            foreach ($row as $value) {
                $value = addslashes($value);
                $value = str_replace("\n", "\\n", $value);
                $output .= "'$value',";
            }
            $output = rtrim($output, ',') . ");\n";
        }
        $output .= "\n";
    }
    
    if (file_put_contents($backupFile, $output)) {
        $success = "Backup berhasil dibuat: " . basename($backupFile);
    } else {
        $error = "Gagal membuat backup!";
    }
}

// Get existing backups
$backups = [];
if (is_dir($backupDir)) {
    $files = scandir($backupDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
            $backups[] = [
                'name' => $file,
                'size' => filesize($backupDir . $file),
                'date' => filemtime($backupDir . $file)
            ];
        }
    }
    // Sort by date descending
    usort($backups, function($a, $b) {
        return $b['date'] - $a['date'];
    });
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backup System - Admin</title>
    <link rel="stylesheet" href="/assets/style.css">
    <style>
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .backup-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }
        .backup-list {
            margin-top: 30px;
        }
        .backup-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .backup-actions {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="backup-card">
            <h1 style="text-align: center; margin-bottom: 30px;">Backup System</h1>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <div style="text-align: center; margin-bottom: 30px;">
                <form method="POST" style="display: inline;">
                    <button type="submit" name="create_backup" class="btn btn-primary">
                        🗄️ Buat Backup Sekarang
                    </button>
                </form>
                <a href="/admin/users.php" class="btn" style="background: #6c757d; color: white;">Kembali</a>
            </div>
            
            <?php if (!empty($backups)): ?>
                <div class="backup-list">
                    <h3>Backup Tersedia</h3>
                    <?php foreach ($backups as $backup): ?>
                        <div class="backup-item">
                            <div>
                                <strong><?= $backup['name'] ?></strong><br>
                                <small>Size: <?= round($backup['size'] / 1024, 2) ?> KB</small> | 
                                <small>Date: <?= date('Y-m-d H:i:s', $backup['date']) ?></small>
                            </div>
                            <div class="backup-actions">
                                <a href="/admin/download_backup.php?file=<?= urlencode($backup['name']) ?>" 
                                   class="btn" style="background: #28a745; color: white;">Download</a>
                                <a href="/admin/delete_backup.php?file=<?= urlencode($backup['name']) ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Hapus backup <?= $backup['name'] ?>?')">Hapus</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #666;">Belum ada backup yang tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>