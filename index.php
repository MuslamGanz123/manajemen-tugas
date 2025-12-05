<?php
require_once __DIR__ . '/app/init.php';

// Jika sudah login, redirect ke dashboard sesuai role
if (is_logged_in()) {
    if ($_SESSION['user']['role'] === 'admin') {
        header('Location: /admin/index.php');
    } else {
        header('Location: /user/index.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskMaster - Kelola Tugas Anda dengan Efisien</title>
    <meta name="description" content="TaskMaster - Aplikasi manajemen tugas modern untuk tim dan individu. Kelola proyek, tugas, dan kolaborasi dengan mudah.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== VARIABLES ===== */
        :root {
            /* Colors */
            --primary-500: #3b82f6;
            --primary-600: #2563eb;
            --primary-700: #1d4ed8;
            --primary-100: #dbeafe;
            --primary-50: #eff6ff;
            --success-500: #10b981;
            --success-600: #059669;
            --warning-500: #f59e0b;
            --warning-600: #d97706;
            --danger-500: #ef4444;
            --danger-600: #dc2626;
            --purple-500: #8b5cf6;
            --pink-500: #ec4899;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --white: #ffffff;
            --black: #000000;
            
            /* Gradients */
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-success: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --gradient-warning: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --gradient-dark: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            
            /* Spacing */
            --space-xs: 0.25rem;
            --space-sm: 0.5rem;
            --space-md: 1rem;
            --space-lg: 1.5rem;
            --space-xl: 2rem;
            --space-2xl: 3rem;
            --space-3xl: 4rem;
            --space-4xl: 6rem;
            
            /* Border Radius */
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
            
            /* Shadows */
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            
            /* Typography */
            --text-xs: 0.75rem;
            --text-sm: 0.875rem;
            --text-base: 1rem;
            --text-lg: 1.125rem;
            --text-xl: 1.25rem;
            --text-2xl: 1.5rem;
            --text-3xl: 1.875rem;
            --text-4xl: 2.25rem;
            --text-5xl: 3rem;
            --text-6xl: 3.75rem;
        }

        /* ===== RESET & BASE STYLES ===== */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            line-height: 1.7;
            color: var(--gray-800);
            background: var(--white);
            overflow-x: hidden;
        }

        /* ===== TYPOGRAPHY ===== */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: var(--space-lg);
            color: var(--gray-900);
        }

        h1 { font-size: var(--text-5xl); }
        h2 { font-size: var(--text-4xl); }
        h3 { font-size: var(--text-3xl); }
        h4 { font-size: var(--text-2xl); }
        h5 { font-size: var(--text-xl); }
        h6 { font-size: var(--text-lg); }

        p {
            margin-bottom: var(--space-md);
            color: var(--gray-600);
        }

        .text-lead {
            font-size: var(--text-xl);
            color: var(--gray-700);
            font-weight: 500;
        }

        /* ===== LAYOUT ===== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--space-lg);
        }

        .container-fluid {
            width: 100%;
            padding: 0 var(--space-lg);
        }

        /* ===== HEADER & NAVIGATION ===== */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--gray-200);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .header.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: var(--shadow-lg);
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: var(--space-md) 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            text-decoration: none;
            font-weight: 800;
            font-size: var(--text-2xl);
            color: var(--primary-600);
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: var(--text-xl);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: var(--space-2xl);
            list-style: none;
        }

        .nav-link {
            text-decoration: none;
            color: var(--gray-700);
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--primary-600);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-600);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: var(--space-md);
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            padding: var(--space-md) var(--space-xl);
            border: none;
            border-radius: var(--radius-lg);
            font-size: var(--text-base);
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: var(--white);
            box-shadow: var(--shadow-md);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-secondary {
            background: var(--white);
            color: var(--primary-600);
            border: 2px solid var(--primary-600);
        }

        .btn-secondary:hover {
            background: var(--primary-600);
            color: var(--white);
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            color: var(--gray-700);
            border: 2px solid var(--gray-300);
        }

        .btn-outline:hover {
            border-color: var(--primary-600);
            color: var(--primary-600);
            transform: translateY(-2px);
        }

        .btn-lg {
            padding: var(--space-lg) var(--space-2xl);
            font-size: var(--text-lg);
        }

        /* ===== HERO SECTION ===== */
        .hero {
            padding: calc(var(--space-4xl) + 60px) 0 var(--space-4xl);
            background: var(--gradient-primary);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-50px, -50px) rotate(360deg); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-title {
            font-size: var(--text-6xl);
            margin-bottom: var(--space-xl);
            color: var(--white);
            animation: slideUp 1s ease-out;
        }

        .hero-subtitle {
            font-size: var(--text-xl);
            margin-bottom: var(--space-2xl);
            color: rgba(255, 255, 255, 0.9);
            animation: slideUp 1s ease-out 0.2s both;
        }

        .hero-actions {
            display: flex;
            gap: var(--space-md);
            justify-content: center;
            flex-wrap: wrap;
            animation: slideUp 1s ease-out 0.4s both;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--space-2xl);
            margin-top: var(--space-4xl);
            animation: slideUp 1s ease-out 0.6s both;
        }

        .stat-item {
            text-align: center;
            padding: var(--space-xl);
            background: rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-xl);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-number {
            font-size: var(--text-4xl);
            font-weight: 800;
            margin-bottom: var(--space-sm);
            color: var(--white);
        }

        .stat-label {
            font-size: var(--text-lg);
            color: rgba(255, 255, 255, 0.8);
        }

        /* ===== FEATURES SECTION ===== */
        .features {
            padding: var(--space-4xl) 0;
            background: var(--white);
        }

        .section-header {
            text-align: center;
            max-width: 600px;
            margin: 0 auto var(--space-4xl);
        }

        .section-title {
            font-size: var(--text-4xl);
            margin-bottom: var(--space-lg);
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--space-2xl);
        }

        .feature-card {
            background: var(--white);
            padding: var(--space-2xl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
            border: 1px solid var(--gray-200);
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-2xl);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto var(--space-lg);
            background: var(--gradient-primary);
            border-radius: var(--radius-2xl);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: var(--text-2xl);
            color: var(--white);
        }

        .feature-title {
            font-size: var(--text-xl);
            margin-bottom: var(--space-md);
            color: var(--gray-900);
        }

        .feature-description {
            color: var(--gray-600);
            line-height: 1.6;
        }

        /* ===== HOW IT WORKS SECTION ===== */
        .how-it-works {
            padding: var(--space-4xl) 0;
            background: var(--gray-50);
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--space-2xl);
            counter-reset: step;
        }

        .step {
            background: var(--white);
            padding: var(--space-2xl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            position: relative;
            text-align: center;
        }

        .step::before {
            counter-increment: step;
            content: counter(step);
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: var(--text-lg);
        }

        .step-icon {
            font-size: var(--text-3xl);
            margin-bottom: var(--space-lg);
            color: var(--primary-500);
        }

        /* ===== TESTIMONIALS SECTION ===== */
        .testimonials {
            padding: var(--space-4xl) 0;
            background: var(--white);
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: var(--space-2xl);
        }

        .testimonial-card {
            background: var(--white);
            padding: var(--space-2xl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
        }

        .testimonial-content {
            font-style: italic;
            color: var(--gray-700);
            margin-bottom: var(--space-lg);
            line-height: 1.6;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: var(--space-md);
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
        }

        .author-info h4 {
            margin-bottom: var(--space-xs);
            font-size: var(--text-lg);
        }

        .author-role {
            color: var(--gray-500);
            font-size: var(--text-sm);
        }

        /* ===== CTA SECTION ===== */
        .cta {
            padding: var(--space-4xl) 0;
            background: var(--gradient-dark);
            color: var(--white);
            text-align: center;
        }

        .cta-title {
            font-size: var(--text-4xl);
            margin-bottom: var(--space-lg);
            color: var(--white);
        }

        .cta-subtitle {
            font-size: var(--text-xl);
            margin-bottom: var(--space-2xl);
            color: rgba(255, 255, 255, 0.9);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--gray-900);
            color: var(--white);
            padding: var(--space-4xl) 0 var(--space-2xl);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: var(--space-2xl);
            margin-bottom: var(--space-2xl);
        }

        .footer-brand .logo {
            margin-bottom: var(--space-lg);
            justify-content: flex-start;
        }

        .footer-description {
            color: var(--gray-400);
            margin-bottom: var(--space-lg);
        }

        .social-links {
            display: flex;
            gap: var(--space-md);
        }

        .social-link {
            width: 40px;
            height: 40px;
            background: var(--gray-800);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-400);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--primary-600);
            color: var(--white);
            transform: translateY(-2px);
        }

        .footer-heading {
            color: var(--white);
            margin-bottom: var(--space-lg);
            font-size: var(--text-lg);
        }

        .footer-links {
            list-style: none;
        }

        .footer-link {
            margin-bottom: var(--space-sm);
        }

        .footer-link a {
            color: var(--gray-400);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-link a:hover {
            color: var(--primary-500);
        }

        .footer-bottom {
            padding-top: var(--space-2xl);
            border-top: 1px solid var(--gray-800);
            text-align: center;
            color: var(--gray-500);
            font-size: var(--text-sm);
        }

        /* ===== ANIMATIONS ===== */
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

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1024px) {
            .hero-title {
                font-size: var(--text-5xl);
            }
            
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: var(--space-2xl);
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero-title {
                font-size: var(--text-4xl);
            }
            
            .hero-stats {
                grid-template-columns: 1fr;
                gap: var(--space-lg);
            }
            
            .hero-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
            
            .features-grid,
            .steps,
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .footer-brand .logo {
                justify-content: center;
            }
            
            .social-links {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 var(--space-md);
            }
            
            .hero {
                padding: calc(var(--space-3xl) + 60px) 0 var(--space-3xl);
            }
            
            .hero-title {
                font-size: var(--text-3xl);
            }
            
            .section-title {
                font-size: var(--text-3xl);
            }
            
            .feature-card,
            .testimonial-card {
                padding: var(--space-xl);
            }
        }

        /* ===== ACCESSIBILITY ===== */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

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

        /* ===== FOCUS STATES ===== */
        button:focus,
        a:focus {
            outline: 2px solid var(--primary-500);
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="container">
            <nav class="nav">
                <a href="#" class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    TaskMaster
                </a>
                
                <ul class="nav-links">
                    <li><a href="#features" class="nav-link">Fitur</a></li>
                    <li><a href="#how-it-works" class="nav-link">Cara Kerja</a></li>
                    <li><a href="#testimonials" class="nav-link">Testimoni</a></li>
                </ul>
                
                <div class="nav-actions">
                    <a href="/login.php" class="btn btn-outline">Masuk</a>
                    <a href="/register.php" class="btn btn-primary">Daftar Gratis</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Kelola Tugas, Raih Produktivitas</h1>
                <p class="hero-subtitle text-lead">
                    TaskMaster membantu tim dan individu mengorganisir pekerjaan, 
                    mengelola proyek, dan mencapai tujuan dengan lebih efisien.
                </p>
                
                <div class="hero-actions">
                    <a href="/register.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-rocket"></i>
                        Mulai Sekarang - Gratis
                    </a>
                    <a href="#features" class="btn btn-secondary btn-lg">
                        <i class="fas fa-play-circle"></i>
                        Lihat Demo
                    </a>
                </div>
                
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Pengguna Aktif</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Tugas Diselesaikan</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">99.9%</div>
                        <div class="stat-label">Uptime</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Fitur Unggulan</h2>
                <p class="text-lead">
                    Dilengkapi dengan fitur-fitur modern yang dirancang untuk 
                    meningkatkan produktivitas dan kolaborasi tim Anda.
                </p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <h3 class="feature-title">Manajemen Proyek</h3>
                    <p class="feature-description">
                        Kelola multiple proyek dengan timeline, milestones, 
                        dan progress tracking yang terintegrasi.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="feature-title">Kolaborasi Tim</h3>
                    <p class="feature-description">
                        Bekerja sama dengan tim secara real-time, berbagi file, 
                        dan berkomunikasi dalam satu platform.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3 class="feature-title">Notifikasi Cerdas</h3>
                    <p class="feature-description">
                        Dapatkan notifikasi tepat waktu untuk deadline, 
                        update tugas, dan aktivitas penting lainnya.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="feature-title">Analitik Mendalam</h3>
                    <p class="feature-description">
                        Pantau performa tim dengan dashboard analitik 
                        dan laporan produktivitas yang detail.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="feature-title">Akses Mobile</h3>
                    <p class="feature-description">
                        Kelola tugas dari mana saja dengan aplikasi mobile 
                        yang responsif dan user-friendly.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Keamanan Data</h3>
                    <p class="feature-description">
                        Data Anda dilindungi dengan enkripsi end-to-end 
                        dan backup otomatis yang terjamin.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Cara Kerja yang Simpel</h2>
                <p class="text-lead">
                    Hanya butuh 3 langkah mudah untuk mulai meningkatkan 
                    produktivitas tim Anda.
                </p>
            </div>
            
            <div class="steps">
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Daftar Akun</h3>
                    <p>Buat akun gratis dalam 30 detik. Tidak perlu kartu kredit.</p>
                </div>
                
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <h3>Buat Proyek</h3>
                    <p>Setup proyek pertama Anda dan undang anggota tim.</p>
                </div>
                
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3>Mulai Bekerja</h3>
                    <p>Buat tugas, tetapkan deadline, dan pantau progress.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Apa Kata Pengguna</h2>
                <p class="text-lead">
                    Dengarkan pengalaman langsung dari tim yang telah 
                    meningkatkan produktivitas mereka dengan TaskMaster.
                </p>
            </div>
            
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        "TaskMaster telah mengubah cara tim kami bekerja. 
                        Produktivitas meningkat 40% dalam 3 bulan pertama!"
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">AS</div>
                        <div class="author-info">
                            <h4>Ahmad Surya</h4>
                            <div class="author-role">CTO di TechInnovate</div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        "Interface yang intuitif dan fitur yang lengkap. 
                        Sempurna untuk tim remote seperti kami."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">SP</div>
                        <div class="author-info">
                            <h4>Siti Pratiwi</h4>
                            <div class="author-role">Project Manager di DigitalCo</div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        "Kolaborasi tim jadi lebih mudah. Semua informasi 
                        terpusat di satu tempat, sangat membantu!"
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">BW</div>
                        <div class="author-info">
                            <h4>Budi Wibowo</h4>
                            <div class="author-role">CEO di StartupHub</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="cta">
        <div class="container">
            <h2 class="cta-title">Siap Meningkatkan Produktivitas Tim Anda?</h2>
            <p class="cta-subtitle">
                Bergabunglah dengan ribuan tim yang telah mempercayai TaskMaster 
                untuk mengelola pekerjaan mereka dengan lebih efisien.
            </p>
            <div class="hero-actions">
                <a href="/register.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-rocket"></i>
                    Daftar Gratis Sekarang
                </a>
                <a href="/login.php" class="btn btn-secondary btn-lg">
                    <i class="fas fa-sign-in-alt"></i>
                    Sudah Punya Akun? Masuk
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="#" class="logo">
                        <div class="logo-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        TaskMaster
                    </a>
                    <p class="footer-description">
                        Solusi manajemen tugas modern untuk tim dan individu. 
                        Tingkatkan produktivitas dan capai tujuan bersama.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h4 class="footer-heading">Produk</h4>
                    <ul class="footer-links">
                        <li class="footer-link"><a href="#features">Fitur</a></li>
                        <li class="footer-link"><a href="#how-it-works">Cara Kerja</a></li>
                        <li class="footer-link"><a href="#testimonials">Testimoni</a></li>
                        <li class="footer-link"><a href="#">Harga</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4 class="footer-heading">Perusahaan</h4>
                    <ul class="footer-links">
                        <li class="footer-link"><a href="#">Tentang Kami</a></li>
                        <li class="footer-link"><a href="#">Blog</a></li>
                        <li class="footer-link"><a href="#">Karir</a></li>
                        <li class="footer-link"><a href="#">Kontak</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4 class="footer-heading">Legal</h4>
                    <ul class="footer-links">
                        <li class="footer-link"><a href="#">Kebijakan Privasi</a></li>
                        <li class="footer-link"><a href="#">Syarat Layanan</a></li>
                        <li class="footer-link"><a href="#">Kebijakan Cookie</a></li>
                        <li class="footer-link"><a href="#">Lisensi</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 TaskMaster. All rights reserved. Made with <i class="fas fa-heart" style="color: #ef4444;"></i> in Indonesia</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const headerOffset = 80;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements
        document.querySelectorAll('.feature-card, .step, .testimonial-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease-out';
            observer.observe(el);
        });
    </script>
</body>
</html> 