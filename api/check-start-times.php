<?php
require_once __DIR__ . '/../app/init.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['reminders' => []]);
    exit;
}

$user_id = $_SESSION['user']['id'];

// Get tasks with start_time that has arrived
$stmt = $pdo->prepare('
    SELECT d.id, d.judul, d.start_time, d.status 
    FROM deskripsi d 
    WHERE d.user_id = ? 
    AND d.start_time IS NOT NULL 
    AND d.start_time <= NOW() 
    AND d.status = "todo"
    ORDER BY d.start_time ASC
');
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll();

$notifications = [];

foreach ($tasks as $task) {
    // Auto-change status to in_progress
    $updateStmt = $pdo->prepare('UPDATE deskripsi SET status = "in_progress" WHERE id = ?');
    $updateStmt->execute([$task['id']]);
    
    $notifications[] = [
        'id' => $task['id'],
        'title' => 'Time to Start Working!',
        'body' => $task['judul'],
        'type' => 'start_time'
    ];
}

echo json_encode(['notifications' => $notifications]);
?>
