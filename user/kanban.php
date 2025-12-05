<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

$user_id = $_SESSION['user']['id'];

// Get all tasks grouped by status
$stmt = $pdo->prepare('SELECT * FROM deskripsi WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$allTasks = $stmt->fetchAll();

$todoTasks = array_filter($allTasks, fn($t) => $t['status'] === 'todo');
$inProgressTasks = array_filter($allTasks, fn($t) => $t['status'] === 'in_progress');
$doneTasks = array_filter($allTasks, fn($t) => $t['status'] === 'done');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanban Board - Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-7xl">
        
        <!-- Header -->
        <header class="glass rounded-2xl shadow-2xl p-6 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                        <div class="bg-green-500 text-white w-12 h-12 rounded-xl flex items-center justify-center text-2xl">
                            📋
                        </div>
                        Kanban Board
                    </h1>
                    <p class="text-gray-600 mt-1">Visualize your workflow</p>
                </div>
                <div class="flex gap-3">
                    <a href="/user/index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-all">
                        ← Dashboard
                    </a>
                    <a href="/user/create.php" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                        ➕ New Task
                    </a>
                </div>
            </div>
        </header>

        <!-- Kanban Board -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- To Do Column -->
            <div class="glass rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-gray-500 to-gray-600 text-white p-4">
                    <h2 class="text-xl font-bold flex items-center justify-between">
                        <span>📝 To Do</span>
                        <span class="bg-white text-gray-800 px-3 py-1 rounded-full text-sm"><?= count($todoTasks) ?></span>
                    </h2>
                </div>
                <div class="p-4 space-y-3 min-h-[400px]">
                    <?php foreach ($todoTasks as $task): ?>
                    <div class="bg-white border-l-4 border-gray-500 p-4 rounded-lg shadow hover:shadow-md transition-all cursor-pointer">
                        <h3 class="font-bold text-gray-800 mb-2"><?= htmlspecialchars($task['judul']) ?></h3>
                        <p class="text-sm text-gray-600 mb-3"><?= htmlspecialchars(substr($task['isi'], 0, 80)) ?>...</p>
                        <div class="flex justify-between items-center text-xs">
                            <span class="px-2 py-1 rounded-full priority-<?= $task['priority'] ?>">
                                <?= ucfirst($task['priority']) ?>
                            </span>
                            <?php if ($task['deadline']): ?>
                            <span class="text-gray-600">⏰ <?= date('d M', strtotime($task['deadline'])) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-3 flex gap-2">
                            <a href="/user/edit.php?id=<?= $task['id'] ?>" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 rounded text-sm font-semibold transition-all">
                                Edit
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($todoTasks)): ?>
                    <div class="text-center py-12 text-gray-500">
                        <div class="text-4xl mb-2">📭</div>
                        <p>No tasks here</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- In Progress Column -->
            <div class="glass rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white p-4">
                    <h2 class="text-xl font-bold flex items-center justify-between">
                        <span>⏳ In Progress</span>
                        <span class="bg-white text-gray-800 px-3 py-1 rounded-full text-sm"><?= count($inProgressTasks) ?></span>
                    </h2>
                </div>
                <div class="p-4 space-y-3 min-h-[400px]">
                    <?php foreach ($inProgressTasks as $task): ?>
                    <div class="bg-white border-l-4 border-yellow-500 p-4 rounded-lg shadow hover:shadow-md transition-all cursor-pointer">
                        <h3 class="font-bold text-gray-800 mb-2"><?= htmlspecialchars($task['judul']) ?></h3>
                        <p class="text-sm text-gray-600 mb-3"><?= htmlspecialchars(substr($task['isi'], 0, 80)) ?>...</p>
                        <div class="flex justify-between items-center text-xs">
                            <span class="px-2 py-1 rounded-full priority-<?= $task['priority'] ?>">
                                <?= ucfirst($task['priority']) ?>
                            </span>
                            <?php if ($task['deadline']): ?>
                            <span class="text-gray-600">⏰ <?= date('d M', strtotime($task['deadline'])) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-3 flex gap-2">
                            <a href="/user/edit.php?id=<?= $task['id'] ?>" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 rounded text-sm font-semibold transition-all">
                                Edit
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($inProgressTasks)): ?>
                    <div class="text-center py-12 text-gray-500">
                        <div class="text-4xl mb-2">📭</div>
                        <p>No tasks here</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Done Column -->
            <div class="glass rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4">
                    <h2 class="text-xl font-bold flex items-center justify-between">
                        <span>✅ Done</span>
                        <span class="bg-white text-gray-800 px-3 py-1 rounded-full text-sm"><?= count($doneTasks) ?></span>
                    </h2>
                </div>
                <div class="p-4 space-y-3 min-h-[400px]">
                    <?php foreach ($doneTasks as $task): ?>
                    <div class="bg-white border-l-4 border-green-500 p-4 rounded-lg shadow hover:shadow-md transition-all cursor-pointer opacity-75">
                        <h3 class="font-bold text-gray-800 mb-2 line-through"><?= htmlspecialchars($task['judul']) ?></h3>
                        <p class="text-sm text-gray-600 mb-3"><?= htmlspecialchars(substr($task['isi'], 0, 80)) ?>...</p>
                        <div class="flex justify-between items-center text-xs">
                            <span class="px-2 py-1 rounded-full bg-green-100 text-green-800">
                                Completed
                            </span>
                            <?php if ($task['deadline']): ?>
                            <span class="text-gray-600">⏰ <?= date('d M', strtotime($task['deadline'])) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-3 flex gap-2">
                            <a href="/user/edit.php?id=<?= $task['id'] ?>" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 rounded text-sm font-semibold transition-all">
                                Edit
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($doneTasks)): ?>
                    <div class="text-center py-12 text-gray-500">
                        <div class="text-4xl mb-2">📭</div>
                        <p>No tasks here</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
