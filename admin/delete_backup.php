<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_role('admin');

if (isset($_GET['file'])) {
    $backupDir = __DIR__ . '/../backups/';
    $fileName = basename($_GET['file']);
    $filePath = $backupDir . $fileName;
    
    if (file_exists($filePath) && pathinfo($fileName, PATHINFO_EXTENSION) === 'sql') {
        unlink($filePath);
    }
}

header('Location: /admin/backup.php');
exit;