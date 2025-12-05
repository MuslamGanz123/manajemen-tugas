<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$task_id = intval($_GET['task_id'] ?? 0);
$user_id = $_SESSION['user']['id'];

// Verify task ownership
if ($task_id > 0) {
    $stmt = $pdo->prepare('SELECT user_id FROM deskripsi WHERE id = ?');
    $stmt->execute([$task_id]);
    $task = $stmt->fetch();
    
    if (!$task || $task['user_id'] != $user_id) {
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
        exit;
    }
}

switch ($action) {
    case 'list':
        // Get all subtasks for a task
        $stmt = $pdo->prepare('SELECT * FROM subtasks WHERE task_id = ? ORDER BY position ASC, id ASC');
        $stmt->execute([$task_id]);
        $subtasks = $stmt->fetchAll();
        echo json_encode(['success' => true, 'subtasks' => $subtasks]);
        break;
        
    case 'add':
        // Add new subtask
        $title = trim($_POST['title'] ?? '');
        if (empty($title)) {
            echo json_encode(['success' => false, 'error' => 'Title required']);
            exit;
        }
        
        $stmt = $pdo->prepare('INSERT INTO subtasks (task_id, title, position) VALUES (?, ?, 0)');
        $stmt->execute([$task_id, $title]);
        $id = $pdo->lastInsertId();
        
        echo json_encode(['success' => true, 'id' => $id]);
        break;
        
    case 'toggle':
        // Toggle subtask completion
        $subtask_id = intval($_POST['subtask_id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE subtasks SET is_completed = NOT is_completed WHERE id = ? AND task_id = ?');
        $stmt->execute([$subtask_id, $task_id]);
        
        echo json_encode(['success' => true]);
        break;
        
    case 'delete':
        // Delete subtask
        $subtask_id = intval($_POST['subtask_id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM subtasks WHERE id = ? AND task_id = ?');
        $stmt->execute([$subtask_id, $task_id]);
        
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
?>
