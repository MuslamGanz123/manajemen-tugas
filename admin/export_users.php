<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_role('admin');

if (isset($_GET['format'])) {
    $format = $_GET['format'];
    $stmt = $pdo->query('SELECT id, username, fullname, role, created_at FROM users ORDER BY id DESC');
    $users = $stmt->fetchAll();
    
    if ($format === 'csv') {
        // Export CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=users_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Username', 'Nama Lengkap', 'Role', 'Tanggal Dibuat']);
        
        foreach ($users as $user) {
            fputcsv($output, [
                $user['id'],
                $user['username'],
                $user['fullname'],
                $user['role'],
                $user['created_at']
            ]);
        }
        fclose($output);
        exit;
        
    } elseif ($format === 'json') {
        // Export JSON
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename=users_' . date('Y-m-d') . '.json');
        echo json_encode($users, JSON_PRETTY_PRINT);
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Data User - Admin</title>
    <link rel="stylesheet" href="/assets/style.css">
    <style>
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .export-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }
        .format-options {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin: 30px 0;
        }
        .format-btn {
            padding: 15px 25px;
            border: 2px solid #667eea;
            border-radius: 8px;
            text-decoration: none;
            color: #667eea;
            font-weight: 600;
            transition: all 0.3s;
            background: white;
        }
        .format-btn:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="export-card">
            <h1 style="margin-bottom: 10px;">Export Data User</h1>
            <p style="color: #666; margin-bottom: 30px;">Pilih format untuk mengexport data user</p>
            
            <div class="format-options">
                <a href="?format=csv" class="format-btn">
                    📊 Export CSV
                </a>
                <a href="?format=json" class="format-btn">
                    📋 Export JSON
                </a>
            </div>
            
            <a href="/admin/users.php" class="back-btn">Kembali ke Kelola User</a>
        </div>
    </div>
</body>
</html>