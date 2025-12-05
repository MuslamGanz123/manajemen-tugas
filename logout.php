<?php
require_once __DIR__ . '/app/init.php';

// Simpan informasi user sebelum logout untuk ditampilkan
$userInfo = $_SESSION['user'] ?? null;

session_unset();
session_destroy();

// Jika ingin langsung redirect, hapus kode HTML dan gunakan ini:
// header('Location: /login.php');
// exit;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Task Manager</title>
    <link rel="stylesheet" href="/assets/style.css">
    <style>
        /* ===== VARIABLES ===== */
        :root {
            /* Colors */
            --primary-500: #3b82f6;
            --primary-600: #2563eb;
            --primary-100: #dbeafe;
            --success-500: #10b981;
            --success-100: #d1fae5;
            --warning-500: #f59e0b;
            --warning-100: #fef3c7;
            --danger-500: #ef4444;
            --danger-100: #fee2e2;
            --info-500: #06b6d4;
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
            --radius-xl: 16px;
            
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
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-900);
            line-height: 1.5;
            padding: var(--space-md);
        }

        /* ===== LOGOUT CONTAINER ===== */
        .logout-container {
            text-align: center;
            background: var(--white);
            padding: var(--space-2xl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            max-width: 500px;
            width: 100%;
            animation: slideUp 0.6s ease-out;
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

        /* ===== LOGOUT ICON ===== */
        .logout-icon {
            font-size: 4rem;
            margin-bottom: var(--space-xl);
            display: block;
            animation: wave 2s ease-in-out infinite;
        }

        @keyframes wave {
            0%, 100% {
                transform: rotate(0deg);
            }
            25% {
                transform: rotate(-10deg);
            }
            75% {
                transform: rotate(10deg);
            }
        }

        /* ===== LOGOUT CONTENT ===== */
        .logout-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: var(--space-md);
            color: var(--gray-900);
        }

        .logout-subtitle {
            font-size: 1.1rem;
            color: var(--gray-600);
            margin-bottom: var(--space-xl);
        }

        .logout-message {
            background: var(--gray-50);
            padding: var(--space-lg);
            border-radius: var(--radius-lg);
            margin-bottom: var(--space-xl);
            border-left: 4px solid var(--info-500);
        }

        .message-title {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: var(--space-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
        }

        .message-text {
            color: var(--gray-700);
            font-size: 0.95rem;
        }

        /* ===== USER INFO ===== */
        .user-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-md);
            margin-bottom: var(--space-xl);
            padding: var(--space-lg);
            background: var(--primary-100);
            border-radius: var(--radius-lg);
            animation: fadeIn 1s ease-out 0.5s both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .user-details h3 {
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-xs);
        }

        .user-role {
            display: inline-block;
            padding: 4px 12px;
            background: var(--primary-500);
            color: var(--white);
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .role-admin {
            background: linear-gradient(135deg, #f59e0b, #eab308);
        }

        .role-user {
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        }

        /* ===== PROGRESS BAR ===== */
        .progress-container {
            background: var(--gray-200);
            border-radius: 20px;
            height: 8px;
            margin: var(--space-xl) 0;
            overflow: hidden;
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--info-500), #0ea5e9);
            height: 100%;
            width: 0%;
            border-radius: 20px;
            animation: progress 3s ease-in-out forwards;
        }

        @keyframes progress {
            0% {
                width: 0%;
            }
            100% {
                width: 100%;
            }
        }

        /* ===== REDIRECT INFO ===== */
        .redirect-info {
            background: var(--gray-50);
            padding: var(--space-lg);
            border-radius: var(--radius-md);
            margin-top: var(--space-xl);
            animation: fadeIn 1s ease-out 1s both;
        }

        .redirect-text {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: var(--space-sm);
        }

        .redirect-path {
            font-weight: 600;
            color: var(--primary-500);
            font-size: 1rem;
        }

        /* ===== MANUAL REDIRECT BUTTONS ===== */
        .manual-redirect {
            margin-top: var(--space-xl);
            padding-top: var(--space-xl);
            border-top: 1px solid var(--gray-200);
            animation: fadeIn 1s ease-out 1.5s both;
        }

        .redirect-buttons {
            display: flex;
            gap: var(--space-md);
            justify-content: center;
        }

        .btn {
            padding: var(--space-md) var(--space-xl);
            border: none;
            border-radius: var(--radius-md);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
        }

        .btn-primary {
            background: var(--primary-500);
            color: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover {
            background: var(--primary-600);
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

        /* ===== STATISTICS ===== */
        .logout-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--space-md);
            margin: var(--space-xl) 0;
            animation: fadeIn 1s ease-out 0.8s both;
        }

        .stat-item {
            background: var(--gray-50);
            padding: var(--space-lg);
            border-radius: var(--radius-md);
            text-align: center;
        }

        .stat-icon {
            font-size: 1.5rem;
            margin-bottom: var(--space-sm);
            display: block;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--gray-600);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: var(--space-xs);
        }

        .stat-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-500);
        }

        /* ===== THANK YOU MESSAGE ===== */
        .thank-you {
            background: linear-gradient(135deg, var(--success-100), var(--primary-100));
            padding: var(--space-xl);
            border-radius: var(--radius-lg);
            margin: var(--space-xl) 0;
            border: 2px solid transparent;
            background-clip: padding-box;
            position: relative;
            animation: fadeIn 1s ease-out 1.2s both;
        }

        .thank-you::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, var(--success-500), var(--primary-500));
            border-radius: var(--radius-lg);
            z-index: -1;
            animation: rotate 3s linear infinite;
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .thank-you-title {
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
        }

        .thank-you-text {
            color: var(--gray-700);
            font-size: 0.95rem;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            .logout-container {
                padding: var(--space-xl);
                margin: var(--space-md);
            }
            
            .logout-icon {
                font-size: 3rem;
            }
            
            .logout-title {
                font-size: 1.5rem;
            }
            
            .user-info {
                flex-direction: column;
                text-align: center;
                gap: var(--space-sm);
            }
            
            .redirect-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
            
            .logout-stats {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: var(--space-sm);
            }
            
            .logout-container {
                padding: var(--space-lg);
            }
            
            .logout-icon {
                font-size: 2.5rem;
            }
            
            .logout-title {
                font-size: 1.25rem;
            }
        }

        /* ===== ACCESSIBILITY ===== */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <!-- Logout Icon -->
        <div class="logout-icon">👋</div>
        
        <!-- Main Content -->
        <h1 class="logout-title">Sampai Jumpa!</h1>
        <p class="logout-subtitle">Anda telah berhasil logout dari sistem</p>
        
        <!-- User Information -->
        <?php if ($userInfo): ?>
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($userInfo['username'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="user-details">
                <h3><?= htmlspecialchars($userInfo['fullname'] ?? $userInfo['username']) ?></h3>
                <span class="user-role role-<?= $userInfo['role'] ?>">
                    <?= $userInfo['role'] ?>
                </span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="logout-stats">
            <div class="stat-item">
                <span class="stat-icon">🕒</span>
                <div class="stat-label">Session Berakhir</div>
                <div class="stat-value"><?= date('H:i') ?></div>
            </div>
            <div class="stat-item">
                <span class="stat-icon">📅</span>
                <div class="stat-label">Hari Ini</div>
                <div class="stat-value"><?= date('d M Y') ?></div>
            </div>
        </div>

        <!-- Thank You Message -->
        <div class="thank-you">
            <div class="thank-you-title">
                <span>🙏</span>
                Terima Kasih Telah Menggunakan Task Manager
            </div>
            <p class="thank-you-text">
                Kami harap pengalaman Anda menggunakan aplikasi kami menyenangkan dan produktif.
                Sampai jumpa di kesempatan berikutnya!
            </p>
        </div>
        
        <!-- Progress Bar -->
        <div class="progress-container">
            <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                <span class="sr-only">Redirect progress</span>
            </div>
        </div>
        
        <!-- Redirect Information -->
        <div class="redirect-info">
            <p class="redirect-text">Anda akan diarahkan ke halaman login dalam:</p>
            <p class="redirect-path" id="countdown">5 detik</p>
        </div>
        
        <!-- Manual Redirect Buttons -->
        <div class="manual-redirect">
            <p style="color: var(--gray-500); font-size: 0.9rem; margin-bottom: var(--space-md);">
                Tidak ingin menunggu?
            </p>
            <div class="redirect-buttons">
                <a href="/login.php" class="btn btn-primary">
                    <span>🚀</span>
                    Login Kembali
                </a>
                <a href="/" class="btn btn-outline">
                    <span>🏠</span>
                    Ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let countdown = 5;
            const countdownElement = document.getElementById('countdown');
            const progressBar = document.querySelector('.progress-bar');
            
            // Update countdown
            const countdownInterval = setInterval(() => {
                countdown--;
                countdownElement.textContent = countdown + ' detik';
                
                if (countdown <= 0) {
                    clearInterval(countdownInterval);
                    window.location.href = '/login.php';
                }
            }, 1000);
            
            // Update progress bar
            const startTime = Date.now();
            const totalTime = 5000; // 5 seconds
            
            function updateProgress() {
                const elapsed = Date.now() - startTime;
                const progress = Math.min((elapsed / totalTime) * 100, 100);
                progressBar.style.width = progress + '%';
                progressBar.setAttribute('aria-valuenow', Math.round(progress));
                
                if (progress < 100) {
                    requestAnimationFrame(updateProgress);
                }
            }
            
            // Start progress animation
            updateProgress();
            
            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    clearInterval(countdownInterval);
                    window.location.href = '/login.php';
                }
                
                if (e.key === 'Escape') {
                    window.location.href = '/';
                }
            });
            
            // Add smooth entrance animation
            document.body.style.opacity = '0';
            setTimeout(() => {
                document.body.style.transition = 'opacity 0.5s ease';
                document.body.style.opacity = '1';
            }, 100);
            
            // Add confetti effect on load
            setTimeout(() => {
                createConfetti();
            }, 1000);
            
            function createConfetti() {
                const colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];
                const confettiCount = 50;
                
                for (let i = 0; i < confettiCount; i++) {
                    const confetti = document.createElement('div');
                    confetti.className = 'confetti';
                    confetti.style.cssText = `
                        position: fixed;
                        width: 10px;
                        height: 10px;
                        background: ${colors[Math.floor(Math.random() * colors.length)]};
                        top: -10px;
                        left: ${Math.random() * 100}%;
                        opacity: ${Math.random() * 0.5 + 0.5};
                        border-radius: ${Math.random() > 0.5 ? '50%' : '0'};
                        animation: confettiFall ${Math.random() * 3 + 2}s linear forwards;
                        z-index: 1000;
                    `;
                    
                    document.body.appendChild(confetti);
                    
                    // Remove confetti after animation
                    setTimeout(() => {
                        confetti.remove();
                    }, 5000);
                }
            }
            
            // Add confetti animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes confettiFall {
                    0% {
                        transform: translateY(0) rotate(0deg);
                    }
                    100% {
                        transform: translateY(100vh) rotate(360deg);
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>