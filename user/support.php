<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

// Configuration - PLEASE UPDATE THESE
$adminWhatsapp = '6281234567890'; // Format: 628...
$adminEmail = 'admin@example.com';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan & Konsultasi - Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F7F9FC] min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-2xl">
        
        <!-- Header -->
        <header class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                    <div class="bg-[#3A5AFE] text-white w-10 h-10 rounded-xl flex items-center justify-center text-xl">
                        💬
                    </div>
                    Bantuan & Konsultasi
                </h1>
                <a href="/user/index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-semibold transition-all">
                    ← Kembali
                </a>
            </div>
        </header>

        <!-- Info Card -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-6 text-center">
            <h2 class="text-xl font-bold text-gray-800 mb-2">Butuh Bantuan atau Ingin Konsultasi?</h2>
            <p class="text-gray-600 mb-8">
                Kami siap mendengar kritik, saran, atau membantu masalah Anda. Silakan hubungi kami melalui saluran di bawah ini.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- WhatsApp -->
                <a href="https://wa.me/<?= $adminWhatsapp ?>?text=Halo%20Admin,%20saya%20ingin%20konsultasi%20tentang%20aplikasi%20Task%20Manager" 
                   target="_blank"
                   class="group bg-green-50 hover:bg-green-100 border-2 border-green-200 rounded-2xl p-6 transition-all hover:-translate-y-1">
                    <div class="w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center text-3xl mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                        📱
                    </div>
                    <h3 class="text-lg font-bold text-green-800 mb-1">WhatsApp</h3>
                    <p class="text-green-600 text-sm">Chat Langsung</p>
                </a>

                <!-- Email -->
                <a href="mailto:<?= $adminEmail ?>?subject=Kritik%20dan%20Saran%20Task%20Manager"
                   class="group bg-blue-50 hover:bg-blue-100 border-2 border-blue-200 rounded-2xl p-6 transition-all hover:-translate-y-1">
                    <div class="w-16 h-16 bg-blue-500 text-white rounded-full flex items-center justify-center text-3xl mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                        📧
                    </div>
                    <h3 class="text-lg font-bold text-blue-800 mb-1">Email</h3>
                    <p class="text-blue-600 text-sm">Kirim Pesan</p>
                </a>
            </div>
        </div>

        <!-- FAQ / Note -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg">
            <div class="flex items-start gap-3">
                <div class="text-2xl">💡</div>
                <div>
                    <h4 class="font-bold text-blue-900">Info</h4>
                    <p class="text-blue-800 text-sm mt-1">
                        Admin biasanya membalas pada jam kerja (09:00 - 17:00). Untuk respon tercepat, silakan gunakan WhatsApp.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <script src="/assets/js/darkmode.js"></script>
</body>
</html>
