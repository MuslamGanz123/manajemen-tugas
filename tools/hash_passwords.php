<?php
// tools/hash_passwords.php
require_once __DIR__ . '/../config.php';


$stmt = $pdo->query('SELECT id, password FROM users');
$users = $stmt->fetchAll();
foreach ($users as $u) {
$pw = $u['password'];
// jika masih MD5 (panjang 32) -> buat hash baru
if (strlen($pw) === 32) {
$new = password_hash($pw, PASSWORD_DEFAULT); // NOTE: ini hanya contoh. Sebenarnya kita harus tahu password asli.
// idealnya reset password melalui email. Untuk demo, set password ke 'password123' terhash:
$new = password_hash('password123', PASSWORD_DEFAULT);
$upd = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
$upd->execute([$new, $u['id']]);
echo "Updated user {$u['id']}\n";
}
}