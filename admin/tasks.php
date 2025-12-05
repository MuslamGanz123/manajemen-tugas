<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_role('admin');

// Get filter parameters
$filterUser = $_GET['user'] ?? '';
$filterPriority = $_GET['priority'] ?? '';
$filterStatus = $_GET['status'] ?? '';

// Build query
$sql = 'SELECT d.*, u.username FROM deskripsi d JOIN users u ON d.user_id = u.id WHERE 1=1';
$params = [];

if ($filterUser) {
    $sql .= ' AND d.user_id = ?';
    $params[] = $filterUser;
}
if ($filterPriority) {
    $sql .= ' AND d.priority = ?';
    $params[] = $filterPriority;
}
if ($filterStatus) {
    $sql .= ' AND d.status = ?';
    $params[] = $filterStatus;
}

$sql .= ' ORDER BY d.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

// Get all users for filter
$users = $pdo->query('SELECT id, username FROM users ORDER BY username')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tasks - Admin</title>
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
                            📝
                        </div>
                        Manage All Tasks
                    </h1>
                    <p class="text-gray-600 mt-1">View and manage tasks from all users</p>
                </div>
                <div class="flex gap-3">
                    <a href="/admin/index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-all">
                        ← Dashboard
                    </a>
                </div>
            </div>
        </header>

        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">🔍 Filters</h3>
            <form method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">User</label>
                    <select name="user" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-[#3A5AFE]">
                        <option value="">All Users</option>
                        <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>" <?= $filterUser == $user['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['username']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Priority</label>
                    <select name="priority" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-[#3A5AFE]">
                        <option value="">All Priorities</option>
                        <option value="low" <?= $filterPriority === 'low' ? 'selected' : '' ?>>Low</option>
                        <option value="medium" <?= $filterPriority === 'medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="high" <?= $filterPriority === 'high' ? 'selected' : '' ?>>High</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-[#3A5AFE]">
                        <option value="">All Status</option>
                        <option value="todo" <?= $filterStatus === 'todo' ? 'selected' : '' ?>>To Do</option>
                        <option value="in_progress" <?= $filterStatus === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="done" <?= $filterStatus === 'done' ? 'selected' : '' ?>>Done</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-[#3A5AFE] hover:bg-[#2948E8] text-white px-6 py-2 rounded-lg font-semibold transition-all">
                        Apply Filters
                    </button>
                </div>
            </form>
        </div>

        <!-- Tasks Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-[#3A5AFE] to-[#8AB4F8] text-white p-6">
                <h2 class="text-2xl font-bold">📋 All Tasks (<?= count($tasks) ?>)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b-2 border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Task</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Priority</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Deadline</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($tasks as $task): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-semibold text-[#3A5AFE]">#<?= $task['id'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($task['username']) ?></td>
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
                                <div class="flex gap-2">
                                    <a href="/user/edit.php?id=<?= $task['id'] ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm font-semibold transition-all">
                                        ✏️
                                    </a>
                                    <a href="/user/delete.php?id=<?= $task['id'] ?>" 
                                       onclick="return confirm('Delete this task?')"
                                       class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm font-semibold transition-all">
                                        🗑️
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="/assets/js/darkmode.js"></script>
</body>
</html>
