<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_role('admin');

$userId = intval($_GET['id'] ?? 0);

// Get user details
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: /admin/users.php');
    exit;
}

// Get user's tasks
$tasksStmt = $pdo->prepare('SELECT * FROM deskripsi WHERE user_id = ? ORDER BY created_at DESC');
$tasksStmt->execute([$userId]);
$tasks = $tasksStmt->fetchAll();

// Calculate statistics
$totalTasks = count($tasks);
$completedTasks = count(array_filter($tasks, fn($t) => $t['status'] === 'done'));
$inProgressTasks = count(array_filter($tasks, fn($t) => $t['status'] === 'in_progress'));
$todoTasks = count(array_filter($tasks, fn($t) => $t['status'] === 'todo'));
$completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User - <?= htmlspecialchars($user['username']) ?></title>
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
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-[#3A5AFE] to-[#8AB4F8] rounded-full flex items-center justify-center text-white font-bold text-2xl">
                        <?= strtoupper(substr($user['username'], 0, 1)) ?>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($user['username']) ?></h1>
                        <p class="text-gray-600"><?= htmlspecialchars($user['fullname'] ?? 'No full name') ?></p>
                    </div>
                </div>
                <a href="/admin/users.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-all">
                    ← Back to Users
                </a>
            </div>
        </header>

        <!-- User Info & Statistics -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- User Info -->
            <div class="bg-white rounded-2xl p-6 shadow-lg">
                <h3 class="text-lg font-bold text-gray-800 mb-4">👤 User Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">User ID</p>
                        <p class="font-semibold text-[#3A5AFE]">#<?= $user['id'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Role</p>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold <?= $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' ?>">
                            <?= $user['role'] === 'admin' ? '👑 Admin' : '👤 User' ?>
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Joined</p>
                        <p class="font-semibold text-gray-800"><?= date('d M Y', strtotime($user['created_at'])) ?></p>
                    </div>
                </div>
            </div>

            <!-- Task Statistics -->
            <div class="lg:col-span-2 grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <p class="text-gray-600 text-sm font-semibold uppercase mb-2">Total</p>
                    <p class="text-3xl font-bold text-[#3A5AFE]"><?= $totalTasks ?></p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <p class="text-gray-600 text-sm font-semibold uppercase mb-2">Completed</p>
                    <p class="text-3xl font-bold text-green-600"><?= $completedTasks ?></p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <p class="text-gray-600 text-sm font-semibold uppercase mb-2">In Progress</p>
                    <p class="text-3xl font-bold text-yellow-600"><?= $inProgressTasks ?></p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <p class="text-gray-600 text-sm font-semibold uppercase mb-2">To Do</p>
                    <p class="text-3xl font-bold text-gray-600"><?= $todoTasks ?></p>
                </div>
            </div>
        </div>

        <!-- User's Tasks -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-[#3A5AFE] to-[#8AB4F8] text-white p-6">
                <h2 class="text-2xl font-bold">📋 User's Tasks (<?= $totalTasks ?>)</h2>
            </div>
            <?php if (empty($tasks)): ?>
            <div class="p-12 text-center text-gray-500">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-lg">This user has no tasks yet</p>
            </div>
            <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b-2 border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Task</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Priority</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Deadline</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($tasks as $task): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-semibold text-[#3A5AFE]">#<?= $task['id'] ?></td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-800"><?= htmlspecialchars($task['judul']) ?></div>
                                <div class="text-sm text-gray-600"><?= htmlspecialchars(substr($task['isi'], 0, 60)) ?>...</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold priority-<?= $task['priority'] ?>">
                                    <?= ucfirst($task['priority']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                    <?= $task['status'] === 'done' ? 'bg-green-100 text-green-800' : 
                                        ($task['status'] === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') ?>">
                                    <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <?= $task['deadline'] ? date('d M Y', strtotime($task['deadline'])) : '-' ?>
                            </td>
                            <td class="px-6 py-4">
                                <a href="/user/edit.php?id=<?= $task['id'] ?>" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm font-semibold transition-all">
                                    ✏️ Edit
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="/assets/js/darkmode.js"></script>
</body>
</html>