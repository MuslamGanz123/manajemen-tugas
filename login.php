<?php
require_once __DIR__ . '/app/init.php';

// Jika sudah login, redirect ke halaman sesuai role
if (is_logged_in()) {
    if ($_SESSION['user']['role'] === 'admin') {
        header('Location: /admin/index.php');
    } else {
        header('Location: /user/index.php');
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'fullname' => $user['fullname'],
            'role' => $user['role']
        ];

        // redirect
        if ($user['role'] === 'admin') header('Location: /admin/index.php');
        else header('Location: /user/index.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Task Manager</title>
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

        /* ===== LOGIN CONTAINER ===== */
        .login-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 1000px;
            width: 100%;
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            min-height: 600px;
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

        /* ===== HERO SECTION ===== */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            color: var(--white);
            padding: var(--space-2xl);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-20px, -20px) rotate(360deg); }
        }

        .hero-icon {
            font-size: 4rem;
            margin-bottom: var(--space-xl);
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: var(--space-md);
            position: relative;
            z-index: 1;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: var(--space-xl);
            position: relative;
            z-index: 1;
        }

        .features-list {
            list-style: none;
            text-align: left;
            position: relative;
            z-index: 1;
        }

        .features-list li {
            margin-bottom: var(--space-md);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            font-size: 0.95rem;
        }

        .feature-icon {
            width: 24px;
            height: 24px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        /* ===== LOGIN FORM SECTION ===== */
        .form-section {
            padding: var(--space-2xl);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            text-align: center;
            margin-bottom: var(--space-2xl);
        }

        .form-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: var(--space-sm);
            color: var(--gray-900);
        }

        .form-subtitle {
            color: var(--gray-600);
            font-size: 1rem;
        }

        /* ===== FORM STYLES ===== */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: var(--space-xl);
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: var(--space-sm);
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.95rem;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: var(--space-lg) var(--space-lg) var(--space-lg) 48px;
            border: 2px solid var(--gray-300);
            border-radius: var(--radius-md);
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: var(--white);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .input-icon {
            position: absolute;
            left: var(--space-lg);
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            font-size: 1.1rem;
        }

        .password-toggle {
            position: absolute;
            right: var(--space-lg);
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-500);
            cursor: pointer;
            font-size: 1.1rem;
        }

        .password-toggle:hover {
            color: var(--gray-700);
        }

        /* ===== ALERT STYLES ===== */
        .alert {
            padding: var(--space-lg);
            border-radius: var(--radius-md);
            border-left: 4px solid;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-error {
            background: var(--danger-100);
            border-color: var(--danger-500);
            color: #7f1d1d;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        /* ===== BUTTON STYLES ===== */
        .btn {
            padding: var(--space-lg);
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

        /* ===== FORM FOOTER ===== */
        .form-footer {
            text-align: center;
            margin-top: var(--space-xl);
            padding-top: var(--space-xl);
            border-top: 1px solid var(--gray-200);
        }

        .register-link {
            color: var(--primary-500);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            transition: color 0.3s ease;
        }

        .register-link:hover {
            color: var(--primary-600);
        }

        /* ===== DEMO ACCOUNTS ===== */
        .demo-accounts {
            background: var(--gray-50);
            padding: var(--space-lg);
            border-radius: var(--radius-md);
            margin-top: var(--space-xl);
            border-left: 4px solid var(--info-500);
        }

        .demo-title {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: var(--space-sm);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        .demo-list {
            list-style: none;
            font-size: 0.875rem;
            color: var(--gray-700);
        }

        .demo-list li {
            margin-bottom: var(--space-xs);
            padding: var(--space-xs);
            background: var(--white);
            border-radius: var(--radius-sm);
            border: 1px solid var(--gray-200);
        }

        .demo-role {
            font-weight: 600;
            color: var(--primary-500);
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }
            
            .hero-section {
                padding: var(--space-xl);
                display: none; /* Sembunyikan hero section di mobile */
            }
            
            .form-section {
                padding: var(--space-xl);
            }
        }

        @media (max-width: 480px) {
            body {
                padding: var(--space-sm);
            }
            
            .form-section {
                padding: var(--space-lg);
            }
            
            .form-title {
                font-size: 1.5rem;
            }
            
            .hero-title {
                font-size: 1.75rem;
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
        .btn:focus,
        .form-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="hero-icon">🚀</div>
            <h1 class="hero-title">Task Manager Pro</h1>
            <p class="hero-subtitle">Kelola tugas Anda dengan efisien dan terorganisir</p>
            
            <ul class="features-list">
                <li>
                    <span class="feature-icon">✅</span>
                    Kelola tugas dengan antarmuka modern
                </li>
                <li>
                    <span class="feature-icon">📊</span>
                    Pantau progress dengan statistik real-time
                </li>
                <li>
                    <span class="feature-icon">👥</span>
                    Kolaborasi dengan tim (Admin)
                </li>
                <li>
                    <span class="feature-icon">🔒</span>
                    Keamanan data terjamin
                </li>
            </ul>
        </div>

        <!-- Login Form Section -->
        <div class="form-section">
            <div class="form-header">
                <h2 class="form-title">Masuk ke Akun Anda</h2>
                <p class="form-subtitle">Selamat datang kembali! Silakan login untuk melanjutkan.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <span>❌</span>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" class="login-form" id="loginForm">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            class="form-input" 
                            placeholder="Masukkan username Anda"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            required
                            autocomplete="username"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input" 
                            placeholder="Masukkan password Anda"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="password-toggle" id="passwordToggle">
                            👁️
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" id="loginBtn">
                    <span>🚀</span>
                    Login ke Dashboard
                </button>
            </form>

            <!-- Demo Accounts -->
            <div class="demo-accounts">
                <div class="demo-title">
                    <span>💡</span>
                    Akun Demo (Jika tersedia)
                </div>
                <ul class="demo-list">
                    <li><span class="demo-role">Admin:</span> admin / password</li>
                    <li><span class="demo-role">User:</span> user1 / password</li>
                </ul>
            </div>

            <div class="form-footer">
                <p>Belum punya akun? 
                    <a href="/register.php" class="register-link">
                        <span>📝</span>
                        Daftar di sini
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');
            const loginBtn = document.getElementById('loginBtn');
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            
            // Password toggle functionality
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                passwordToggle.textContent = type === 'password' ? '👁️' : '👁️‍🗨️';
            });
            
            // Form submission loading state
            loginForm.addEventListener('submit', function() {
                loginBtn.innerHTML = '<span>⏳</span> Memproses...';
                loginBtn.classList.add('loading');
                loginBtn.disabled = true;
            });
            
            // Auto-focus on username field
            document.getElementById('username').focus();
            
            // Enter key submission
            loginForm.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    loginForm.dispatchEvent(new Event('submit'));
                }
            });
            
            // Input validation
            const inputs = loginForm.querySelectorAll('input[required]');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.style.borderColor = 'var(--success-500)';
                    } else {
                        this.style.borderColor = 'var(--gray-300)';
                    }
                });
            });
            
            // Add smooth entrance animation
            document.body.style.opacity = '0';
            setTimeout(() => {
                document.body.style.transition = 'opacity 0.5s ease';
                document.body.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>