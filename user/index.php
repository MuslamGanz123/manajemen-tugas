<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

// Check for delete message
if (isset($_SESSION['delete_message'])) {
    $deleteMessage = $_SESSION['delete_message'];
    unset($_SESSION['delete_message']);
}

$user_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT * FROM deskripsi WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();

// Calculate statistics
$totalTasks = count($items);
$completedTasks = count(array_filter($items, function($item) {
    return $item['status'] === 'done';
}));
$inProgressTasks = count(array_filter($items, function($item) {
    return $item['status'] === 'in_progress';
}));
$todoTasks = count(array_filter($items, function($item) {
    return $item['status'] === 'todo';
}));

// Urgent tasks (deadline within 24 hours)
$urgentTasks = array_filter($items, function($item) {
    if (!$item['deadline']) return false;
    $deadline = strtotime($item['deadline']);
    $now = time();
    $diff = $deadline - $now;
    return $diff > 0 && $diff <= 86400; // 24 hours
});

// Overdue tasks
$overdueTasks = array_filter($items, function($item) {
    if (!$item['deadline']) return false;
    return strtotime($item['deadline']) < time() && $item['status'] !== 'done';
});

$completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#3b82f6">
</head>
<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 min-h-screen">
    
    <!-- Alert Messages -->
    <?php if (isset($deleteMessage)): ?>
    <div class="fixed top-4 right-4 z-50 animate-slide-in">
        <div class="<?= $deleteMessage['type'] === 'success' ? 'bg-green-100 border-green-500 text-green-900' : 'bg-red-100 border-red-500 text-red-900' ?> border-l-4 p-4 rounded-lg shadow-lg max-w-md">
            <div class="flex items-center">
                <span class="text-2xl mr-3"><?= $deleteMessage['type'] === 'success' ? '✅' : '❌' ?></span>
                <span class="font-semibold"><?= $deleteMessage['message'] ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="container mx-auto px-4 py-6 max-w-7xl">
        
        <!-- Header -->
        <header class="glass rounded-2xl shadow-2xl p-6 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                        <div class="bg-blue-500 text-white w-12 h-12 rounded-xl flex items-center justify-center text-2xl">
                            📊
                        </div>
                        Smart Dashboard
                    </h1>
                    <p class="text-gray-600 mt-1">Welcome back, <span class="font-semibold"><?= htmlspecialchars($_SESSION['user']['username']) ?></span>!</p>
                </div>
                <div class="flex gap-3">
                    <a href="/user/create.php" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                        <span>➕</span> New Task
                    </a>
                    <a href="/logout.php" class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                        <span>🚪</span> Logout
                    </a>
                </div>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Total Tasks -->
            <div class="glass rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Total Tasks</p>
                        <p class="text-4xl font-bold text-blue-600 mt-2"><?= $totalTasks ?></p>
                    </div>
                    <div class="text-5xl">📊</div>
                </div>
            </div>

            <!-- Completed -->
            <div class="glass rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Completed</p>
                        <p class="text-4xl font-bold text-green-600 mt-2"><?= $completedTasks ?></p>
                    </div>
                    <div class="text-5xl">✅</div>
                </div>
            </div>

            <!-- In Progress -->
            <div class="glass rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">In Progress</p>
                        <p class="text-4xl font-bold text-yellow-600 mt-2"><?= $inProgressTasks ?></p>
                    </div>
                    <div class="text-5xl">⏳</div>
                </div>
            </div>

            <!-- Completion Rate -->
            <div class="glass rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase tracking-wide">Completion</p>
                        <p class="text-4xl font-bold text-purple-600 mt-2"><?= $completionRate ?>%</p>
                    </div>
                    <div class="text-5xl">🎯</div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column - Tasks List -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Urgent Tasks -->
                <?php if (count($urgentTasks) > 0): ?>
                <div class="glass rounded-2xl shadow-xl overflow-hidden">
                    <div class="bg-gradient-to-r from-red-500 to-orange-500 text-white p-4">
                        <h2 class="text-xl font-bold flex items-center gap-2">
                            <span>🚨</span> Urgent Tasks (Due in 24h)
                        </h2>
                    </div>
                    <div class="p-4 space-y-3">
                        <?php foreach ($urgentTasks as $task): ?>
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg hover:shadow-md transition-all">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-800"><?= htmlspecialchars($task['judul']) ?></h3>
                                    <p class="text-sm text-gray-600 mt-1"><?= htmlspecialchars(substr($task['isi'], 0, 80)) ?>...</p>
                                    <p class="text-xs text-red-600 font-semibold mt-2">⏰ Due: <?= date('d M Y H:i', strtotime($task['deadline'])) ?></p>
                                </div>
                                <a href="/user/edit.php?id=<?= $task['id'] ?>" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all">
                                    Edit
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Overdue Tasks -->
                <?php if (count($overdueTasks) > 0): ?>
                <div class="glass rounded-2xl shadow-xl overflow-hidden">
                    <div class="bg-gradient-to-r from-red-600 to-red-700 text-white p-4">
                        <h2 class="text-xl font-bold flex items-center gap-2">
                            <span>⚠️</span> Overdue Tasks
                        </h2>
                    </div>
                    <div class="p-4 space-y-3">
                        <?php foreach ($overdueTasks as $task): ?>
                        <div class="bg-red-100 border-l-4 border-red-700 p-4 rounded-lg hover:shadow-md transition-all">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-800"><?= htmlspecialchars($task['judul']) ?></h3>
                                    <p class="text-sm text-gray-600 mt-1"><?= htmlspecialchars(substr($task['isi'], 0, 80)) ?>...</p>
                                    <p class="text-xs text-red-700 font-semibold mt-2">⏰ Was due: <?= date('d M Y H:i', strtotime($task['deadline'])) ?></p>
                                </div>
                                <a href="/user/edit.php?id=<?= $task['id'] ?>" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all">
                                    Edit
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- All Tasks -->
                <div class="glass rounded-2xl shadow-xl overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 text-white p-4">
                        <h2 class="text-xl font-bold flex items-center gap-2">
                            <span>📝</span> All Tasks
                        </h2>
                    </div>
                    
                    <?php if (empty($items)): ?>
                    <div class="p-12 text-center">
                        <div class="text-6xl mb-4 opacity-50">📭</div>
                        <h3 class="text-xl font-bold text-gray-700 mb-2">No Tasks Yet</h3>
                        <p class="text-gray-600 mb-6">Start by creating your first task!</p>
                        <a href="/user/create.php" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg transition-all">
                            <span>➕</span> Create First Task
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b-2 border-gray-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Task</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Priority</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Deadline</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($items as $item): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-800"><?= htmlspecialchars($item['judul']) ?></div>
                                        <div class="text-sm text-gray-600"><?= htmlspecialchars(substr($item['isi'], 0, 60)) ?>...</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold priority-<?= $item['priority'] ?>">
                                            <?= ucfirst($item['priority']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                            <?= $item['status'] === 'done' ? 'bg-green-100 text-green-800' : 
                                                ($item['status'] === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') ?>">
                                            <?= ucfirst(str_replace('_', ' ', $item['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?= $item['deadline'] ? date('d M Y', strtotime($item['deadline'])) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <a href="/user/edit.php?id=<?= $item['id'] ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm font-semibold transition-all">
                                                ✏️
                                            </a>
                                            <a href="/user/delete.php?id=<?= $item['id'] ?>" 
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
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">
                
                <!-- Quick Actions -->
                <div class="glass rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span>⚡</span> Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <a href="/user/create.php" class="block bg-blue-500 hover:bg-blue-600 text-white text-center py-3 rounded-lg font-semibold shadow-md hover:shadow-lg transition-all">
                            ➕ New Task
                        </a>
                        <a href="/user/calendar.php" class="block bg-purple-500 hover:bg-purple-600 text-white text-center py-3 rounded-lg font-semibold shadow-md hover:shadow-lg transition-all">
                            📅 Calendar View
                        </a>
                        <a href="/user/kanban.php" class="block bg-green-500 hover:bg-green-600 text-white text-center py-3 rounded-lg font-semibold shadow-md hover:shadow-lg transition-all">
                            📋 Kanban Board
                        </a>
                        <a href="/user/reminders.php" class="block bg-orange-500 hover:bg-orange-600 text-white text-center py-3 rounded-lg font-semibold shadow-md hover:shadow-lg transition-all">
                            🔔 Reminders
                        </a>
                    </div>
                </div>

                <!-- Category Breakdown -->
                <div class="glass rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span>🏷️</span> Categories
                    </h3>
                    <div class="space-y-2">
                        <?php
                        $categories = [];
                        foreach ($items as $item) {
                            $cat = $item['category'] ?? 'General';
                            if (!isset($categories[$cat])) $categories[$cat] = 0;
                            $categories[$cat]++;
                        }
                        foreach ($categories as $cat => $count):
                        ?>
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded-lg">
                            <span class="font-semibold text-gray-700"><?= htmlspecialchars($cat) ?></span>
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-bold"><?= $count ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Progress Chart -->
                <div class="glass rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span>📈</span> Progress
                    </h3>
                    <div class="relative pt-1">
                        <div class="flex mb-2 items-center justify-between">
                            <div>
                                <span class="text-xs font-semibold inline-block text-blue-600">
                                    Completion Rate
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-semibold inline-block text-blue-600">
                                    <?= $completionRate ?>%
                                </span>
                            </div>
                        </div>
                        <div class="overflow-hidden h-4 mb-4 text-xs flex rounded-full bg-blue-200">
                            <div style="width:<?= $completionRate ?>%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-blue-500 to-purple-500 transition-all duration-500"></div>
                        </div>
                    </div>
                    <div class="space-y-2 mt-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">✅ Done</span>
                            <span class="font-bold text-green-600"><?= $completedTasks ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">⏳ In Progress</span>
                            <span class="font-bold text-yellow-600"><?= $inProgressTasks ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">📝 To Do</span>
                            <span class="font-bold text-gray-600"><?= $todoTasks ?></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="/assets/js/notifications.js"></script>
</body>
</html>