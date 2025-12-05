<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_role('admin');

// Handle delete user
if (isset($_GET['delete'])) {
    $userId = intval($_GET['delete']);
    if ($userId > 0) {
        // Don't allow deleting yourself
        if ($userId != $_SESSION['user']['id']) {
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$userId]);
            header('Location: /admin/users.php?msg=deleted');
            exit;
        }
    }
}

// Get all users
$users = $pdo->query('
    SELECT u.*, 
           COUNT(DISTINCT d.id) as total_tasks,
           COUNT(DISTINCT CASE WHEN d.status = "done" THEN d.id END) as completed_tasks
    FROM users u
    LEFT JOIN deskripsi d ON u.id = d.user_id
    GROUP BY u.id
    ORDER BY u.created_at DESC
')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #F7F9FC; }
    </style>
</head>
<body class="min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-7xl">
        
        <!-- Header -->
        <header class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                        <div class="bg-[#3A5AFE] text-white w-12 h-12 rounded-xl flex items-center justify-center text-2xl">
                            👥
                        </div>
                        User Management
                    </h1>
                    <p class="text-gray-600 mt-1">Manage all users in the system</p>
                </div>
                <div class="flex gap-3">
                    <a href="/admin/index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-all">
                        ← Dashboard
                    </a>
                    <a href="/admin/add_user.php" class="bg-[#3A5AFE] hover:bg-[#2948E8] text-white px-6 py-3 rounded-lg font-semibold transition-all shadow-lg">
                        ➕ Add User
                    </a>
                </div>
            </div>
        </header>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-900 p-4 rounded-lg mb-6">
            ✅ User deleted successfully!
        </div>
        <?php endif; ?>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-[#3A5AFE] to-[#8AB4F8] text-white p-6">
                <h2 class="text-2xl font-bold">👥 All Users (<?= count($users) ?>)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b-2 border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Username</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Full Name</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Tasks</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Completed</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Joined</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($users as $user): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-semibold text-[#3A5AFE]">#<?= $user['id'] ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-10 h-10 bg-gradient-to-br from-[#3A5AFE] to-[#8AB4F8] rounded-full flex items-center justify-center text-white font-bold">
                                        <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                    </div>
                                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($user['username']) ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($user['fullname'] ?? '-') ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' ?>">
                                    <?= $user['role'] === 'admin' ? '👑 Admin' : '👤 User' ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800"><?= $user['total_tasks'] ?></td>
                            <td class="px-6 py-4 text-sm font-semibold text-green-600"><?= $user['completed_tasks'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="/admin/view_user.php?id=<?= $user['id'] ?>" 
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm font-semibold transition-all">
                                        👁️ View
                                    </a>
                                    <?php if ($user['id'] != $_SESSION['user']['id']): ?>
                                    <a href="/admin/users.php?delete=<?= $user['id'] ?>" 
                                       onclick="return confirm('Delete user <?= htmlspecialchars($user['username']) ?>? All their tasks will be deleted too!')"
                                       class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm font-semibold transition-all">
                                        🗑️
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div class="bg-white rounded-2xl p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Total Users</p>
                        <p class="text-3xl font-bold text-[#3A5AFE] mt-2"><?= count($users) ?></p>
                    </div>
                    <div class="text-5xl">👥</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Admin Users</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2">
                            <?= count(array_filter($users, fn($u) => $u['role'] === 'admin')) ?>
                        </p>
                    </div>
                    <div class="text-5xl">👑</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Regular Users</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2">
                            <?= count(array_filter($users, fn($u) => $u['role'] === 'user')) ?>
                        </p>
                    </div>
                    <div class="text-5xl">👤</div>
                </div>
            </div>
        </div>
    </div>

    <script src="/assets/js/darkmode.js"></script>
    <script src="/assets/js/toast.js"></script>
</body>
</html>