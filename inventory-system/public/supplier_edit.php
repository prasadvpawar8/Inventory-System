<?php
require_once __DIR__ . '/../inc/auth.php';
requireLogin();
require_once __DIR__ . '/../inc/db.php';
$id = $_GET['id'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!empty($_POST['id'])) {
    $stmt = $pdo->prepare('UPDATE suppliers SET name=?, email=?, phone=?, address=? WHERE id=?');
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['phone'], $_POST['address'], $_POST['id']]);
  } else {
    $stmt = $pdo->prepare('INSERT INTO suppliers (name, email, phone, address) VALUES (?,?,?,?)');
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['phone'], $_POST['address']]);
  }
  header('Location: suppliers.php'); exit;
}
$supplier = null;
if ($id) {
  $supplier = $pdo->prepare('SELECT * FROM suppliers WHERE id = ?');
  $supplier->execute([$id]);
  $supplier = $supplier->fetch();
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Supplier</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card">
    <div class="card-body">
      <h4><?= $supplier ? 'Edit' : 'Add' ?> Supplier</h4>
      <form method="post">
        <input type="hidden" name="id" value="<?= $supplier['id'] ?? '' ?>">
        <div class="mb-2"><input class="form-control" name="name" placeholder="Name" value="<?=htmlspecialchars($supplier['name'] ?? '')?>"></div>
        <div class="mb-2"><input class="form-control" name="email" placeholder="Email" value="<?=htmlspecialchars($supplier['email'] ?? '')?>"></div>
        <div class="mb-2"><input class="form-control" name="phone" placeholder="Phone" value="<?=htmlspecialchars($supplier['phone'] ?? '')?>"></div>
        <div class="mb-2"><textarea class="form-control" name="address" placeholder="Address"><?=htmlspecialchars($supplier['address'] ?? '')?></textarea></div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="javascript:history.back()" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
