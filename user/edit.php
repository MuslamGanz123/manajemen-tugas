<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM deskripsi WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user']['id']]);
$item = $stmt->fetch();

if (!$item) { 
    echo 'Task not found or access denied.'; 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';
    $status = $_POST['status'] ?? 'todo';
    $category = trim($_POST['category'] ?? 'General');
    
    if ($judul === '' || $isi === '') {
        $error = 'Title and description are required.';
    } else {
        $deadlineValue = $deadline ? $deadline : null;
        $u = $pdo->prepare('UPDATE deskripsi SET judul = ?, isi = ?, deadline = ?, priority = ?, status = ?, category = ?, updated_at = NOW() WHERE id = ? AND user_id = ?');
        $u->execute([$judul, $isi, $deadlineValue, $priority, $status, $category, $id, $_SESSION['user']['id']]);
        
        // Update or create reminder
        if ($deadline) {
            $remindAt = date('Y-m-d H:i:s', strtotime($deadline) - 3600); // 1 hour before
            $checkReminder = $pdo->prepare('SELECT id FROM reminders WHERE task_id = ?');
            $checkReminder->execute([$id]);
            
            if ($checkReminder->fetch()) {
                $updateReminder = $pdo->prepare('UPDATE reminders SET remind_at = ?, is_sent = 0 WHERE task_id = ?');
                $updateReminder->execute([$remindAt, $id]);
            } else {
                $insertReminder = $pdo->prepare('INSERT INTO reminders (task_id, remind_at) VALUES (?, ?)');
                $insertReminder->execute([$id, $remindAt]);
            }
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
    <title>Edit Task - Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-4xl">
        
        <!-- Header -->
        <header class="glass rounded-2xl shadow-2xl p-6 mb-6">
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <div class="bg-yellow-500 text-white w-12 h-12 rounded-xl flex items-center justify-center text-2xl">
                    ✏️
                </div>
                Edit Task
            </h1>
            <div class="flex items-center gap-2 text-gray-600 mt-2">
                <a href="/user/index.php" class="text-blue-500 hover:underline">Dashboard</a>
                <span>→</span>
                <span>Edit Task #<?= $item['id'] ?></span>
            </div>
        </header>

        <!-- Form -->
        <div class="glass rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white p-6">
                <h2 class="text-2xl font-bold">✏️ Update Task Details</h2>
                <p class="opacity-90 mt-1">Modify the information below to update your task</p>
            </div>

            <div class="p-8">
                <?php if (!empty($error)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-900 p-4 rounded-lg mb-6">
                    <strong>⚠️ Error:</strong> <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <!-- Task Info -->
                <div class="bg-gray-50 border-2 border-gray-200 rounded-lg p-4 mb-6 grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600 font-semibold">Task ID:</span>
                        <span class="text-blue-600 font-bold ml-2">#<?= $item['id'] ?></span>
                    </div>
                    <div>
                        <span class="text-gray-600 font-semibold">Created:</span>
                        <span class="text-gray-800 ml-2"><?= date('d M Y', strtotime($item['created_at'])) ?></span>
                    </div>
                    <?php if ($item['updated_at']): ?>
                    <div>
                        <span class="text-gray-600 font-semibold">Last Updated:</span>
                        <span class="text-gray-800 ml-2"><?= date('d M Y', strtotime($item['updated_at'])) ?></span>
                    </div>
                    <?php endif; ?>
                </div>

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
                            value="<?= htmlspecialchars($item['judul']) ?>" 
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
                            required
                        ><?= htmlspecialchars($item['isi']) ?></textarea>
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
                                <option value="low" <?= $item['priority'] === 'low' ? 'selected' : '' ?>>🟢 Low</option>
                                <option value="medium" <?= $item['priority'] === 'medium' ? 'selected' : '' ?>>🟡 Medium</option>
                                <option value="high" <?= $item['priority'] === 'high' ? 'selected' : '' ?>>🔴 High</option>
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
                                <option value="todo" <?= $item['status'] === 'todo' ? 'selected' : '' ?>>📝 To Do</option>
                                <option value="in_progress" <?= $item['status'] === 'in_progress' ? 'selected' : '' ?>>⏳ In Progress</option>
                                <option value="done" <?= $item['status'] === 'done' ? 'selected' : '' ?>>✅ Done</option>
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
                                value="<?= htmlspecialchars($item['category'] ?? 'General') ?>" 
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
                            value="<?= $item['deadline'] ? date('Y-m-d\TH:i', strtotime($item['deadline'])) : '' ?>"
                        >
                        <p class="text-sm text-gray-600 mt-1">💡 A reminder will be set 1 hour before the deadline</p>
                    </div>
                    <!-- Subtasks Section -->
                    <div class="bg-gray-50 border-2 border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">✅ Subtasks</h3>
                        <div class="space-y-3">
                            <div class="flex gap-2">
                                <input type="text" id="subtaskInput" class="flex-1 px-4 py-2 border-2 border-gray-300 rounded-lg" placeholder="Add a subtask...">
                                <button type="button" id="addSubtaskBtn" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-semibold">➕ Add</button>
                            </div>
                            <div id="subtasksContainer" class="space-y-2"></div>
                        </div>
                    </div>
                    <!-- Actions -->
                    <div class="flex gap-4 pt-6 border-t border-gray-200">
                        <a href="/user/index.php" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold text-center transition-all">
                            ← Cancel
                        </a>
                        <button type="submit" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                            💾 Update Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="/assets/js/darkmode.js"></script>
<script src="/assets/js/subtasks.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        subtasksManager = new SubtasksManager(<?= $item['id'] ?>);
    });
</script>
</body>
</html>