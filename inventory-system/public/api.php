<?php
require_once __DIR__ . '/../inc/auth.php';
requireLogin();
require_once __DIR__ . '/../inc/db.php';
$action = $_GET['action'] ?? '';
if ($action === 'mark_seen') {
  $stmt = $pdo->prepare('UPDATE notifications SET seen = 1 WHERE id = ?');
  $stmt->execute([$_POST['id']]);
  echo json_encode(['ok'=>true]);
  exit;
}
if ($action === 'low_stock_count') {
  $count = $pdo->query('SELECT COUNT(*) FROM products WHERE stock <= min_stock')->fetchColumn();
  echo json_encode(['count'=>intval($count)]);
  exit;
}
http_response_code(400);
echo json_encode(['error'=>'invalid action']);
