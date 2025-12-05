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
    $fullname = trim($_POST['fullname'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // cek username
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username sudah dipakai.';
        } else {
            $pw = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password, fullname, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$username, $pw, $fullname, 'user']);
            
            // Set success message for login page
            $_SESSION['register_success'] = 'Registrasi berhasil! Silakan login dengan akun Anda.';
            
            header('Location: /login.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Task Manager</title>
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

        /* ===== REGISTER CONTAINER ===== */
        .register-container {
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
            background: linear-gradient(135deg, var(--success-500), #059669);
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

        .benefits-list {
            list-style: none;
            text-align: left;
            position: relative;
            z-index: 1;
        }

        .benefits-list li {
            margin-bottom: var(--space-md);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            font-size: 0.95rem;
        }

        .benefit-icon {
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

        /* ===== REGISTER FORM SECTION ===== */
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
        .register-form {
            display: flex;
            flex-direction: column;
            gap: var(--space-lg);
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
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .required::after {
            content: ' *';
            color: var(--danger-500);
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

        .password-strength {
            height: 4px;
            background: var(--gray-200);
            border-radius: 2px;
            margin-top: var(--space-xs);
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .strength-weak { background: var(--danger-500); width: 25%; }
        .strength-fair { background: var(--warning-500); width: 50%; }
        .strength-good { background: #84cc16; width: 75%; }
        .strength-strong { background: var(--success-500); width: 100%; }

        .password-hints {
            font-size: 0.8rem;
            color: var(--gray-500);
            margin-top: var(--space-xs);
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
            background: var(--success-500);
            color: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover {
            background: #059669;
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

        .login-link {
            color: var(--primary-500);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            transition: color 0.3s ease;
        }

        .login-link:hover {
            color: var(--primary-600);
        }

        /* ===== PASSWORD REQUIREMENTS ===== */
        .password-requirements {
            background: var(--gray-50);
            padding: var(--space-lg);
            border-radius: var(--radius-md);
            margin-top: var(--space-lg);
            border-left: 4px solid var(--info-500);
        }

        .requirements-title {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: var(--space-sm);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        .requirements-list {
            list-style: none;
            font-size: 0.875rem;
            color: var(--gray-700);
        }

        .requirements-list li {
            margin-bottom: var(--space-xs);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        .requirement-met {
            color: var(--success-500);
        }

        .requirement-unmet {
            color: var(--gray-400);
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            .register-container {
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
    <div class="register-container">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="hero-icon">🎉</div>
            <h1 class="hero-title">Bergabung Bersama Kami</h1>
            <p class="hero-subtitle">Mulai kelola tugas Anda dengan lebih efisien</p>
            
            <ul class="benefits-list">
                <li>
                    <span class="benefit-icon">🚀</span>
                    Akses ke semua fitur task management
                </li>
                <li>
                    <span class="benefit-icon">📊</span>
                    Pantau progress dengan dashboard interaktif
                </li>
                <li>
                    <span class="benefit-icon">🔔</span>
                    Notifikasi dan reminder otomatis
                </li>
                <li>
                    <span class="benefit-icon">💾</span>
                    Simpan dan kelola semua tugas Anda
                </li>
            </ul>
        </div>

        <!-- Register Form Section -->
        <div class="form-section">
            <div class="form-header">
                <h2 class="form-title">Buat Akun Baru</h2>
                <p class="form-subtitle">Isi form berikut untuk mulai menggunakan Task Manager</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <span>❌</span>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" class="register-form" id="registerForm">
                <div class="form-group">
                    <label class="form-label required" for="fullname">
                        <span>👤</span>
                        Nama Lengkap
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">📝</span>
                        <input 
                            type="text" 
                            id="fullname" 
                            name="fullname" 
                            class="form-input" 
                            placeholder="Masukkan nama lengkap Anda"
                            value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>"
                            required
                            autocomplete="name"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label required" for="username">
                        <span>🔑</span>
                        Username
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            class="form-input" 
                            placeholder="Pilih username unik"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            required
                            autocomplete="username"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label required" for="password">
                        <span>🔒</span>
                        Password
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔑</span>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input" 
                            placeholder="Buat password yang kuat"
                            required
                            autocomplete="new-password"
                        >
                        <button type="button" class="password-toggle" id="passwordToggle">
                            👁️
                        </button>
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-bar" id="passwordStrengthBar"></div>
                    </div>
                    <div class="password-hints" id="passwordHints">
                        Password harus minimal 6 karakter
                    </div>
                </div>

                <!-- Password Requirements -->
                <div class="password-requirements">
                    <div class="requirements-title">
                        <span>📋</span>
                        Kriteria Password
                    </div>
                    <ul class="requirements-list" id="passwordRequirements">
                        <li id="reqLength" class="requirement-unmet">✓ Minimal 6 karakter</li>
                        <li id="reqUppercase" class="requirement-unmet">✓ Mengandung huruf besar</li>
                        <li id="reqLowercase" class="requirement-unmet">✓ Mengandung huruf kecil</li>
                        <li id="reqNumber" class="requirement-unmet">✓ Mengandung angka</li>
                    </ul>
                </div>

                <button type="submit" class="btn btn-primary" id="registerBtn">
                    <span>🚀</span>
                    Daftar Sekarang
                </button>
            </form>

            <div class="form-footer">
                <p>Sudah punya akun? 
                    <a href="/login.php" class="login-link">
                        <span>🔐</span>
                        Login di sini
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const registerForm = document.getElementById('registerForm');
            const registerBtn = document.getElementById('registerBtn');
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            const passwordStrengthBar = document.getElementById('passwordStrengthBar');
            const passwordHints = document.getElementById('passwordHints');
            
            // Password toggle functionality
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                passwordToggle.textContent = type === 'password' ? '👁️' : '👁️‍🗨️';
            });
            
            // Password strength checker
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                let hints = [];
                
                // Reset requirements
                document.querySelectorAll('.requirement-unmet, .requirement-met').forEach(el => {
                    el.className = 'requirement-unmet';
                });
                
                // Check length
                if (password.length >= 6) {
                    strength += 25;
                    document.getElementById('reqLength').className = 'requirement-met';
                } else {
                    hints.push('minimal 6 karakter');
                }
                
                // Check uppercase
                if (/[A-Z]/.test(password)) {
                    strength += 25;
                    document.getElementById('reqUppercase').className = 'requirement-met';
                } else {
                    hints.push('huruf besar');
                }
                
                // Check lowercase
                if (/[a-z]/.test(password)) {
                    strength += 25;
                    document.getElementById('reqLowercase').className = 'requirement-met';
                } else {
                    hints.push('huruf kecil');
                }
                
                // Check numbers
                if (/[0-9]/.test(password)) {
                    strength += 25;
                    document.getElementById('reqNumber').className = 'requirement-met';
                } else {
                    hints.push('angka');
                }
                
                // Update strength bar
                passwordStrengthBar.className = 'password-strength-bar';
                if (strength <= 25) {
                    passwordStrengthBar.classList.add('strength-weak');
                    passwordHints.textContent = 'Password lemah' + (hints.length ? ', butuh: ' + hints.join(', ') : '');
                } else if (strength <= 50) {
                    passwordStrengthBar.classList.add('strength-fair');
                    passwordHints.textContent = 'Password cukup' + (hints.length ? ', butuh: ' + hints.join(', ') : '');
                } else if (strength <= 75) {
                    passwordStrengthBar.classList.add('strength-good');
                    passwordHints.textContent = 'Password baik' + (hints.length ? ', tingkatkan dengan: ' + hints.join(', ') : '');
                } else {
                    passwordStrengthBar.classList.add('strength-strong');
                    passwordHints.textContent = 'Password kuat dan aman!';
                }
            });
            
            // Form submission loading state
            registerForm.addEventListener('submit', function(e) {
                const password = passwordInput.value;
                
                // Basic password validation
                if (password.length < 6) {
                    e.preventDefault();
                    passwordHints.textContent = 'Password harus minimal 6 karakter!';
                    passwordHints.style.color = 'var(--danger-500)';
                    passwordInput.focus();
                    return;
                }
                
                registerBtn.innerHTML = '<span>⏳</span> Membuat Akun...';
                registerBtn.classList.add('loading');
                registerBtn.disabled = true;
            });
            
            // Auto-focus on fullname field
            document.getElementById('fullname').focus();
            
            // Enter key submission
            registerForm.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    registerForm.dispatchEvent(new Event('submit'));
                }
            });
            
            // Input validation with visual feedback
            const inputs = registerForm.querySelectorAll('input[required]');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.style.borderColor = 'var(--success-500)';
                    } else {
                        this.style.borderColor = 'var(--gray-300)';
                    }
                });
            });
            
            // Username availability check (simulated)
            const usernameInput = document.getElementById('username');
            usernameInput.addEventListener('blur', function() {
                if (this.value.length >= 3) {
                    // Simulate username check - in real app, this would be an AJAX call
                    setTimeout(() => {
                        this.style.borderColor = 'var(--success-500)';
                    }, 500);
                }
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