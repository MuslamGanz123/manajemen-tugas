<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';
    $status = $_POST['status'] ?? 'todo';
    $category = trim($_POST['category'] ?? 'General');
    
    if ($judul === '' || $isi === '') {
        $error = 'Judul dan isi wajib diisi.';
    } else {
        // Insert with new fields
        $stmt = $pdo->prepare('INSERT INTO deskripsi (user_id, judul, isi, deadline, priority, status, category) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $deadlineValue = $deadline ? $deadline : null;
        $stmt->execute([$_SESSION['user']['id'], $judul, $isi, $deadlineValue, $priority, $status, $category]);
        
        // Create reminder if deadline is set
        if ($deadline) {
            $taskId = $pdo->lastInsertId();
            $remindAt = date('Y-m-d H:i:s', strtotime($deadline) - 3600); // 1 hour before
            $reminderStmt = $pdo->prepare('INSERT INTO reminders (task_id, remind_at) VALUES (?, ?)');
            $reminderStmt->execute([$taskId, $remindAt]);
        }
        
        header('Location: /user/index.php'); 
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Task - Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-4xl">
        
        <!-- Header -->
        <header class="glass rounded-2xl shadow-2xl p-6 mb-6">
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <div class="bg-blue-500 text-white w-12 h-12 rounded-xl flex items-center justify-center text-2xl">
                    📝
                </div>
                Create New Task
            </h1>
            <div class="flex items-center gap-2 text-gray-600 mt-2">
                <a href="/user/index.php" class="text-blue-500 hover:underline">Dashboard</a>
                <span>→</span>
                <span>New Task</span>
            </div>
        </header>

        <!-- Form -->
        <div class="glass rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-purple-500 text-white p-6">
                <h2 class="text-2xl font-bold">📋 Task Details</h2>
                <p class="opacity-90 mt-1">Fill in the information below to create your task</p>
            </div>

            <div class="p-8">
                <?php if (!empty($error)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-900 p-4 rounded-lg mb-6">
                    <strong>⚠️ Error:</strong> <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <form method="post" class="space-y-6">
                    <!-- Title -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="judul">
                            Task Title <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="judul" 
                            name="judul" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                            value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>" 
                            placeholder="e.g., Complete project proposal"
                            required
                        >
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="isi">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="isi" 
                            name="isi" 
                            rows="6"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                            placeholder="Describe your task in detail..."
                            required
                        ><?= htmlspecialchars($_POST['isi'] ?? '') ?></textarea>
                    </div>

                    <!-- Grid for Priority, Status, Category -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Priority -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2" for="priority">
                                Priority
                            </label>
                            <select 
                                id="priority" 
                                name="priority" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                            >
                                <option value="low">🟢 Low</option>
                                <option value="medium" selected>🟡 Medium</option>
                                <option value="high">🔴 High</option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2" for="status">
                                Status
                            </label>
                            <select 
                                id="status" 
                                name="status" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                            >
                                <option value="todo" selected>📝 To Do</option>
                                <option value="in_progress">⏳ In Progress</option>
                                <option value="done">✅ Done</option>
                            </select>
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2" for="category">
                                Category
                            </label>
                            <input 
                                type="text" 
                                id="category" 
                                name="category" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                                value="<?= htmlspecialchars($_POST['category'] ?? 'General') ?>" 
                                placeholder="e.g., Work, Personal, School"
                            >
                        </div>
                    </div>

                    <!-- Deadline -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2" for="deadline">
                            Deadline (Optional)
                        </label>
                        <input 
                            type="datetime-local" 
                            id="deadline" 
                            name="deadline" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                            value="<?= htmlspecialchars($_POST['deadline'] ?? '') ?>"
                        >
                        <p class="text-sm text-gray-600 mt-1">💡 A reminder will be set 1 hour before the deadline</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-4 pt-6 border-t border-gray-200">
                        <a href="/user/index.php" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold text-center transition-all">
                            ← Cancel
                        </a>
                        <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                            💾 Create Task
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tips -->
        <div class="glass rounded-2xl p-6 mt-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span>💡</span> Tips for Effective Tasks
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
                <div class="flex gap-3">
                    <span class="text-2xl">🎯</span>
                    <div>
                        <strong>Be Specific:</strong> Clear titles help you stay focused
                    </div>
                </div>
                <div class="flex gap-3">
                    <span class="text-2xl">⏰</span>
                    <div>
                        <strong>Set Deadlines:</strong> Stay on track with time limits
                    </div>
                </div>
                <div class="flex gap-3">
                    <span class="text-2xl">🏷️</span>
                    <div>
                        <strong>Use Categories:</strong> Organize tasks by project or area
                    </div>
                </div>
                <div class="flex gap-3">
                    <span class="text-2xl">🔔</span>
                    <div>
                        <strong>Enable Notifications:</strong> Never miss important deadlines
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>