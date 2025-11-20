<?php
require_once __DIR__ . '/../inc/auth.php';
requireLogin();
require_once __DIR__ . '/../inc/db.php';
$orders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Inventory</a>
    <div class="d-flex align-items-center ms-auto">
      <a class="btn btn-outline-light btn-sm me-2" href="order_create.php">Create Order</a>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container mt-4">
  <div class="card">
    <div class="card-body">
      <table class="table table-striped">
        <thead><tr><th>ID</th><th>Customer</th><th>Status</th><th>Total</th><th>Created</th></tr></thead>
        <tbody>
          <?php foreach($orders as $o): ?>
            <tr><td><?=$o['id']?></td><td><?=htmlspecialchars($o['customer_name'])?></td><td><?=$o['status']?></td><td><?=$o['total_amount']?></td><td><?=$o['created_at']?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<footer class="mt-4 text-center">
  <a href="javascript:history.back()" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
