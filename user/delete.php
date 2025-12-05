<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

$id = intval($_GET['id'] ?? 0);

// Ambil data task sebelum dihapus untuk konfirmasi
$stmt = $pdo->prepare('SELECT * FROM deskripsi WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user']['id']]);
$task = $stmt->fetch();

if (!$task) {
    header('Location: /user/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Proses penghapusan jika konfirmasi diterima
    $stmt = $pdo->prepare('DELETE FROM deskripsi WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $_SESSION['user']['id']]);
    
    // Set session message untuk feedback
    $_SESSION['delete_message'] = [
        'type' => 'success',
        'message' => 'Task "' . htmlspecialchars($task['judul']) . '" berhasil dihapus!'
    ];
    
    header('Location: /user/index.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Task - Task Manager</title>
    <link rel="stylesheet" href="/assets/style.css">
    <style>
        /* ===== VARIABLES ===== */
        :root {
            /* Colors */
            --primary-500: #3b82f6;
            --primary-600: #2563eb;
            --danger-500: #ef4444;
            --danger-600: #dc2626;
            --danger-100: #fee2e2;
            --warning-500: #f59e0b;
            --warning-100: #fef3c7;
            --success-500: #10b981;
            --success-100: #d1fae5;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-900: #111827;
            --white: #ffffff;
            
            /* Spacing */
            --space-xs: 0.25rem;
            --space-sm: 0.5rem;
            --space-md: 0.75rem;
            --space-lg: 1rem;
            --space-xl: 1.5rem;
            --space-2xl: 2rem;
            
            /* Border Radius */
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            
            /* Shadows */
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
            --shadow-xl: 0 20px 25px rgba(0,0,0,0.1);
        }

        /* ===== RESET & BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: var(--space-md);
            color: var(--gray-900);
            line-height: 1.5;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== LAYOUT ===== */
        .container {
            max-width: 600px;
            width: 100%;
            margin: 0 auto;
        }

        /* ===== CONFIRMATION CARD ===== */
        .confirmation-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .confirmation-header {
            background: linear-gradient(135deg, var(--danger-500), var(--danger-600));
            color: var(--white);
            padding: var(--space-2xl);
            text-align: center;
        }

        .warning-icon {
            font-size: 3rem;
            margin-bottom: var(--space-md);
            display: block;
        }

        .confirmation-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: var(--space-sm);
        }

        .confirmation-subtitle {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .confirmation-content {
            padding: var(--space-2xl);
        }

        /* ===== TASK PREVIEW ===== */
        .task-preview {
            background: var(--gray-50);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-md);
            padding: var(--space-xl);
            margin-bottom: var(--space-xl);
        }

        .preview-header {
            display: flex;
            align-items: center;
            gap: var(--space-md);
            margin-bottom: var(--space-lg);
        }

        .task-icon {
            width: 48px;
            height: 48px;
            background: var(--primary-500);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .task-info {
            flex: 1;
        }

        .task-info h3 {
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-xs);
            font-size: 1.25rem;
        }

        .task-meta {
            color: var(--gray-500);
            font-size: 0.875rem;
        }

        .task-content {
            background: var(--white);
            padding: var(--space-lg);
            border-radius: var(--radius-md);
            border-left: 4px solid var(--danger-500);
        }

        .task-description {
            color: var(--gray-700);
            line-height: 1.6;
            max-height: 200px;
            overflow-y: auto;
        }

        .task-description::-webkit-scrollbar {
            width: 6px;
        }

        .task-description::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 3px;
        }

        .task-description::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 3px;
        }

        /* ===== WARNING MESSAGE ===== */
        .warning-message {
            background: var(--danger-100);
            border: 2px solid var(--danger-500);
            border-radius: var(--radius-md);
            padding: var(--space-lg);
            margin-bottom: var(--space-xl);
        }

        .warning-title {
            font-weight: 700;
            color: var(--danger-600);
            margin-bottom: var(--space-sm);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            font-size: 1.1rem;
        }

        .warning-list {
            list-style: none;
            color: var(--gray-700);
        }

        .warning-list li {
            margin-bottom: var(--space-xs);
            padding-left: var(--space-lg);
            position: relative;
        }

        .warning-list li::before {
            content: '⚠️';
            position: absolute;
            left: 0;
        }

        /* ===== FORM ACTIONS ===== */
        .form-actions {
            display: flex;
            gap: var(--space-md);
            justify-content: center;
        }

        .btn {
            padding: var(--space-lg) var(--space-2xl);
            border: none;
            border-radius: var(--radius-md);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            min-width: 160px;
        }

        .btn-danger {
            background: var(--danger-500);
            color: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .btn-danger:hover {
            background: var(--danger-600);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline {
            background: var(--white);
            color: var(--gray-700);
            border: 2px solid var(--gray-300);
        }

        .btn-outline:hover {
            border-color: var(--primary-500);
            color: var(--primary-500);
            transform: translateY(-2px);
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            body {
                padding: var(--space-sm);
                align-items: flex-start;
                padding-top: var(--space-xl);
            }
            
            .confirmation-header {
                padding: var(--space-xl);
            }
            
            .confirmation-content {
                padding: var(--space-xl);
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                min-width: auto;
            }
        }

        @media (max-width: 480px) {
            .confirmation-header {
                padding: var(--space-lg);
            }
            
            .confirmation-content {
                padding: var(--space-lg);
            }
            
            .task-preview {
                padding: var(--space-lg);
            }
            
            .preview-header {
                flex-direction: column;
                text-align: center;
                gap: var(--space-sm);
            }
            
            .task-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }
        }

        /* ===== LOADING STATE ===== */
        .btn.loading {
            position: relative;
            color: transparent;
        }

        .btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* ===== FOCUS STATES ===== */
        .btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        .btn-danger:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="confirmation-card">
            <div class="confirmation-header">
                <span class="warning-icon">🗑️</span>
                <h1 class="confirmation-title">Hapus Task</h1>
                <p class="confirmation-subtitle">Konfirmasi penghapusan task</p>
            </div>

            <div class="confirmation-content">
                <!-- Task Preview -->
                <div class="task-preview">
                    <div class="preview-header">
                        <div class="task-icon">📝</div>
                        <div class="task-info">
                            <h3><?= htmlspecialchars($task['judul']) ?></h3>
                            <div class="task-meta">
                                ID: #<?= $task['id'] ?> • Dibuat: <?= date('d M Y H:i', strtotime($task['created_at'])) ?>
                            </div>
                        </div>
                    </div>
                    <div class="task-content">
                        <div class="task-description">
                            <?= nl2br(htmlspecialchars($task['isi'])) ?>
                        </div>
                    </div>
                </div>

                <!-- Warning Message -->
                <div class="warning-message">
                    <div class="warning-title">
                        <span>⚠️</span>
                        Perhatian! Tindakan ini tidak dapat dibatalkan
                    </div>
                    <ul class="warning-list">
                        <li>Task yang dihapus tidak dapat dikembalikan</li>
                        <li>Semua data task akan hilang secara permanen</li>
                        <li>Tindakan ini akan mempengaruhi statistik Anda</li>
                        <li>Pastikan ini adalah task yang ingin Anda hapus</li>
                    </ul>
                </div>

                <!-- Confirmation Form -->
                <form method="POST" id="deleteForm">
                    <div class="form-actions">
                        <a href="/user/index.php" class="btn btn-outline">
                            <span>←</span>
                            Batalkan & Kembali
                        </a>
                        <button type="submit" class="btn btn-danger" id="deleteBtn">
                            <span>🗑️</span>
                            Ya, Hapus Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.getElementById('deleteForm');
            const deleteBtn = document.getElementById('deleteBtn');
            const cancelBtn = document.querySelector('.btn-outline');
            
            // Enhanced confirmation
            deleteForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const confirmed = confirm('🚨 KONFIRMASI AKHIR\n\nApakah Anda YAKIN 100% ingin menghapus task ini?\n\n"<?= addslashes($task['judul']) ?>"\n\nTindakan ini TIDAK DAPAT DIBATALKAN!');
                
                if (confirmed) {
                    // Show loading state
                    deleteBtn.innerHTML = '<span>⏳</span> Menghapus...';
                    deleteBtn.classList.add('loading');
                    deleteBtn.disabled = true;
                    cancelBtn.style.opacity = '0.6';
                    cancelBtn.style.pointerEvents = 'none';
                    
                    // Submit form after short delay
                    setTimeout(() => {
                        deleteForm.submit();
                    }, 1500);
                }
            });

            // Add keyboard shortcut support
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    window.location.href = '/user/index.php';
                }
            });

            // Prevent accidental form submission
            deleteBtn.addEventListener('click', function(e) {
                if (!deleteBtn.classList.contains('loading')) {
                    e.preventDefault();
                    deleteForm.dispatchEvent(new Event('submit'));
                }
            });
        });
    </script>
</body>
</html>