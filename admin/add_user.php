<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $role = $_POST['role'] ?? 'user';
    
    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        // Check if username exists
        $check = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $check->execute([$username]);
        
        if ($check->fetch()) {
            $error = 'Username already exists.';
        } else {
            // Create user
            $hashedPassword = md5($password); // Using MD5 to match existing system
            $stmt = $pdo->prepare('INSERT INTO users (username, password, fullname, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$username, $hashedPassword, $fullname, $role]);
            
            header('Location: /admin/users.php?msg=created');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New User - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #F7F9FC; }
    </style>
</head>
<body class="min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-2xl">
        
        <!-- Header -->
        <header class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <div class="flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <div class="bg-[#3A5AFE] text-white w-12 h-12 rounded-xl flex items-center justify-center text-2xl">
                        ➕
                    </div>
                    Add New User
                </h1>
                <a href="/admin/users.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-all">
                    ← Back
                </a>
            </div>
        </header>

        <!-- Form -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-[#3A5AFE] to-[#8AB4F8] text-white p-6">
                <h2 class="text-2xl font-bold">👤 User Details</h2>
            </div>

            <div class="p-8">
                <?php if (!empty($error)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-900 p-4 rounded-lg mb-6">
                    <strong>⚠️ Error:</strong> <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <form method="post" class="space-y-6">
                    <!-- Username -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="username">
                            Username <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-[#3A5AFE] focus:ring-2 focus:ring-blue-200 transition-all"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" 
                            required
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="password">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-[#3A5AFE] focus:ring-2 focus:ring-blue-200 transition-all"
                            required
                        >
                    </div>

                    <!-- Full Name -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="fullname">
                            Full Name (Optional)
                        </label>
                        <input 
                            type="text" 
                            id="fullname" 
                            name="fullname" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-[#3A5AFE] focus:ring-2 focus:ring-blue-200 transition-all"
                            value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>"
                        >
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="role">
                            Role
                        </label>
                        <select 
                            id="role" 
                            name="role" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-[#3A5AFE] focus:ring-2 focus:ring-blue-200 transition-all"
                        >
                            <option value="user">👤 User</option>
                            <option value="admin">👑 Admin</option>
                        </select>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-4 pt-6 border-t border-gray-200">
                        <a href="/admin/users.php" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold text-center transition-all">
                            Cancel
                        </a>
                        <button type="submit" class="flex-1 bg-[#3A5AFE] hover:bg-[#2948E8] text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                            ➕ Create User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="/assets/js/darkmode.js"></script>
</body>
</html>