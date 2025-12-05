<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_role('admin');

// Get statistics
$totalUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalTasks = $pdo->query('SELECT COUNT(*) FROM deskripsi')->fetchColumn();
$completedTasks = $pdo->query("SELECT COUNT(*) FROM deskripsi WHERE status = 'done'")->fetchColumn();
$overdueTasks = $pdo->query("SELECT COUNT(*) FROM deskripsi WHERE deadline < NOW() AND status != 'done'")->fetchColumn();
$inProgressTasks = $pdo->query("SELECT COUNT(*) FROM deskripsi WHERE status = 'in_progress'")->fetchColumn();

// Recent tasks
$recentTasks = $pdo->query('SELECT d.*, u.username FROM deskripsi d JOIN users u ON d.user_id = u.id ORDER BY d.created_at DESC LIMIT 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F7F9FC] min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-7xl">
        
        <!-- Header -->
        <header class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                        <div class="bg-[#3A5AFE] text-white w-12 h-12 rounded-xl flex items-center justify-center text-2xl">
                            👑
                        </div>
                        Admin Dashboard
                    </h1>
                    <p class="text-gray-600 mt-1">Welcome, <?= htmlspecialchars($_SESSION['user']['username']) ?></p>
                </div>
                <div class="flex gap-3">
                    <a href="/logout.php" class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold transition-all">
                        🚪 Logout
                    </a>
                </div>
            </div>
        </header>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Total Users -->
            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Total Users</p>
                        <p class="text-4xl font-bold text-[#3A5AFE] mt-2"><?= $totalUsers ?></p>
                    </div>
                    <div class="text-5xl">👥</div>
                </div>
            </div>

            <!-- Total Tasks -->
            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Total Tasks</p>
                        <p class="text-4xl font-bold text-[#3A5AFE] mt-2"><?= $totalTasks ?></p>
                    </div>
                    <div class="text-5xl">📋</div>
                </div>
            </div>

            <!-- Completed -->
            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Completed</p>
                        <p class="text-4xl font-bold text-green-600 mt-2"><?= $completedTasks ?></p>
                    </div>
                    <div class="text-5xl">✅</div>
                </div>
            </div>

            <!-- Overdue -->
            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Overdue</p>
                        <p class="text-4xl font-bold text-red-600 mt-2"><?= $overdueTasks ?></p>
                    </div>
                    <div class="text-5xl">⚠️</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <a href="/admin/users.php" class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all hover:-translate-y-1">
                <div class="text-center">
                    <div class="text-6xl mb-4">👥</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Manage Users</h3>
                    <p class="text-gray-600">View and manage all users</p>
                </div>
            </a>

            <a href="/admin/tasks.php" class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all hover:-translate-y-1">
                <div class="text-center">
                    <div class="text-6xl mb-4">📝</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Manage Tasks</h3>
                    <p class="text-gray-600">View and edit all tasks</p>
                </div>
            </a>
        </div>

        <!-- Recent Tasks -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-[#3A5AFE] to-[#8AB4F8] text-white p-6">
                <h2 class="text-2xl font-bold">📋 Recent Tasks</h2>
            </div>
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b-2 border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">User</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Task</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($recentTasks as $task): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-semibold text-[#3A5AFE]">#<?= $task['id'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($task['username']) ?></td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800"><?= htmlspecialchars($task['judul']) ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                        <?= $task['status'] === 'done' ? 'bg-green-100 text-green-800' : 
                                            ($task['status'] === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') ?>">
                                        <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= date('d M Y', strtotime($task['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="/assets/js/darkmode.js"></script>
</body>
</html>