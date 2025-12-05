<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_role('admin');


$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
header('Location: /admin/users.php'); exit;
}
// hindari admin menghapus dirinya sendiri
if ($id === $_SESSION['user']['id']) {
echo 'Tidak bisa menghapus akun sendiri.'; exit;
}
$stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
$stmt->execute([$id]);
header('Location: /admin/users.php');
exit;