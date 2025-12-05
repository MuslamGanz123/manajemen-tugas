<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

header('Content-Type: application/json');

$user_id = $_SESSION['user']['id'];

// Get all tasks with upcoming reminders (within next 5 minutes)
$stmt = $pdo->prepare("
    SELECT d.id, d.judul, d.deadline, r.id as reminder_id, r.remind_at
    FROM deskripsi d
    LEFT JOIN reminders r ON d.id = r.task_id
    WHERE d.user_id = ? 
    AND r.is_sent = 0
    AND r.remind_at <= DATE_ADD(NOW(), INTERVAL 5 MINUTE)
    AND r.remind_at >= NOW()
");
$stmt->execute([$user_id]);
$reminders = $stmt->fetchAll();

// Mark reminders as sent
if (!empty($reminders)) {
    $reminderIds = array_column($reminders, 'reminder_id');
    $placeholders = implode(',', array_fill(0, count($reminderIds), '?'));
    $updateStmt = $pdo->prepare("UPDATE reminders SET is_sent = 1 WHERE id IN ($placeholders)");
    $updateStmt->execute($reminderIds);
}

// Format response
$response = [
    'reminders' => array_map(function($r) {
        return [
            'id' => $r['reminder_id'],
            'task_id' => $r['id'],
            'title' => $r['judul'],
            'deadline' => $r['deadline'],
            'remind_at' => $r['remind_at']
        ];
    }, $reminders)
];

echo json_encode($response);
