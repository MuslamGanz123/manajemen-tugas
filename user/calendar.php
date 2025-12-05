<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

$user_id = $_SESSION['user']['id'];

// Get current month/year
$month = isset($_GET['month']) ? intval($_GET['month']) : date('n');
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// Get all tasks with deadlines for this month
$stmt = $pdo->prepare('SELECT * FROM deskripsi WHERE user_id = ? AND deadline IS NOT NULL AND MONTH(deadline) = ? AND YEAR(deadline) = ? ORDER BY deadline ASC');
$stmt->execute([$user_id, $month, $year]);
$tasks = $stmt->fetchAll();

// Group tasks by day
$tasksByDay = [];
foreach ($tasks as $task) {
    $day = date('j', strtotime($task['deadline']));
    if (!isset($tasksByDay[$day])) $tasksByDay[$day] = [];
    $tasksByDay[$day][] = $task;
}

// Calendar helpers
$firstDay = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = date('t', $firstDay);
$dayOfWeek = date('w', $firstDay);
$monthName = date('F Y', $firstDay);

$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }

$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar - Task Manager</title>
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
                        <div class="bg-purple-500 text-white w-12 h-12 rounded-xl flex items-center justify-center text-2xl">
                            📅
                        </div>
                        Calendar View
                    </h1>
                    <p class="text-gray-600 mt-1"><?= $monthName ?></p>
                </div>
                <div class="flex gap-3">
                    <a href="/user/index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-all">
                        ← Dashboard
                    </a>
                </div>
            </div>
        </header>

        <!-- Month Navigation -->
        <div class="glass rounded-2xl shadow-xl p-6 mb-6">
            <div class="flex justify-between items-center">
                <a href="?month=<?= $prevMonth ?>&year=<?= $prevYear ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-all">
                    ← Previous
                </a>
                <h2 class="text-2xl font-bold text-gray-800"><?= $monthName ?></h2>
                <a href="?month=<?= $nextMonth ?>&year=<?= $nextYear ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-all">
                    Next →
                </a>
            </div>
        </div>

        <!-- Calendar -->
        <div class="glass rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-pink-500 text-white p-4">
                <div class="grid grid-cols-7 gap-2 text-center font-bold">
                    <div>Sun</div>
                    <div>Mon</div>
                    <div>Tue</div>
                    <div>Wed</div>
                    <div>Thu</div>
                    <div>Fri</div>
                    <div>Sat</div>
                </div>
            </div>
            
            <div class="p-4">
                <div class="grid grid-cols-7 gap-2">
                    <?php
                    // Empty cells before first day
                    for ($i = 0; $i < $dayOfWeek; $i++) {
                        echo '<div class="bg-gray-100 rounded-lg p-2 min-h-[100px]"></div>';
                    }
                    
                    // Days of month
                    for ($day = 1; $day <= $daysInMonth; $day++) {
                        $isToday = ($day == date('j') && $month == date('n') && $year == date('Y'));
                        $hasTasks = isset($tasksByDay[$day]);
                        
                        echo '<div class="bg-white border-2 ' . ($isToday ? 'border-blue-500' : 'border-gray-200') . ' rounded-lg p-2 min-h-[100px] hover:shadow-md transition-all">';
                        echo '<div class="font-bold text-gray-800 mb-2">' . $day . '</div>';
                        
                        if ($hasTasks) {
                            foreach ($tasksByDay[$day] as $task) {
                                $priorityClass = 'priority-' . $task['priority'];
                                echo '<div class="text-xs ' . $priorityClass . ' p-1 rounded mb-1 truncate" title="' . htmlspecialchars($task['judul']) . '">';
                                echo htmlspecialchars(substr($task['judul'], 0, 20));
                                echo '</div>';
                            }
                        }
                        
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Tasks List for Selected Month -->
        <?php if (!empty($tasks)): ?>
        <div class="glass rounded-2xl shadow-xl mt-6 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-purple-500 text-white p-4">
                <h2 class="text-xl font-bold">📋 Tasks This Month</h2>
            </div>
            <div class="p-6 space-y-3">
                <?php foreach ($tasks as $task): ?>
                <div class="bg-white border-l-4 border-blue-500 p-4 rounded-lg shadow hover:shadow-md transition-all">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800"><?= htmlspecialchars($task['judul']) ?></h3>
                            <p class="text-sm text-gray-600 mt-1"><?= htmlspecialchars(substr($task['isi'], 0, 100)) ?>...</p>
                            <div class="flex gap-3 mt-2 text-xs">
                                <span class="px-2 py-1 rounded-full priority-<?= $task['priority'] ?>">
                                    <?= ucfirst($task['priority']) ?>
                                </span>
                                <span class="text-gray-600">⏰ <?= date('d M Y H:i', strtotime($task['deadline'])) ?></span>
                            </div>
                        </div>
                        <a href="/user/edit.php?id=<?= $task['id'] ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all">
                            Edit
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
