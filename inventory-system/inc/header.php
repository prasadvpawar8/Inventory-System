<?php
$current_page = basename($_SERVER['PHP_SELF']);
$low_stock_count = $pdo->query('SELECT COUNT(*) FROM products WHERE stock <= min_stock')->fetchColumn();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Inventory') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    body { display: flex; }
    .sidebar { width: 250px; min-height: 100vh; background-color: #343a40; color: white; }
    .sidebar .nav-link { color: #adb5bd; }
    .sidebar .nav-link.active { color: white; font-weight: bold; }
    .sidebar .nav-link:hover { color: #f8f9fa; }
    .content { flex-grow: 1; padding: 30px; background-color: #f8f9fa; }
  </style>
</head>
<body>
<div class="sidebar p-3 d-flex flex-column">
  <h4 class="mb-4">Inventory</h4>
  <ul class="nav nav-pills flex-column mb-auto">
    <li class="nav-item"><a href="dashboard.php" class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>"><i class="bi bi-grid-fill me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a href="products.php" class="nav-link <?= in_array($current_page, ['products.php', 'product_edit.php']) ? 'active' : '' ?>"><i class="bi bi-box-seam-fill me-2"></i>Products</a></li>
    <li class="nav-item"><a href="orders.php" class="nav-link <?= in_array($current_page, ['orders.php', 'order_create.php', 'order_view.php']) ? 'active' : '' ?>"><i class="bi bi-receipt-cutoff me-2"></i>Orders</a></li>
    <li class="nav-item"><a href="suppliers.php" class="nav-link <?= in_array($current_page, ['suppliers.php', 'supplier_edit.php']) ? 'active' : '' ?>"><i class="bi bi-truck me-2"></i>Suppliers</a></li>
  </ul>
  <hr>
  <div class="dropdown">
    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
      <i class="bi bi-person-circle fs-4 me-2"></i>
      <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
    </a>
    <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
      <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
    </ul>
  </div>
</div>
<div class="content">