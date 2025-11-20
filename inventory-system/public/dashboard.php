<?php
$title = 'Dashboard';
require_once __DIR__ . '/../inc/auth.php';
requireLogin();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/header.php';

$low = $pdo->query('SELECT * FROM products WHERE stock <= min_stock')->fetchAll();
$totalProducts = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalSuppliers = $pdo->query('SELECT COUNT(*) FROM suppliers')->fetchColumn();
$totalOrders = $pdo->query('SELECT COUNT(*) FROM orders WHERE status = "processed"')->fetchColumn();
?>

<h1 class="mb-4">Dashboard</h1>

<div class="row mb-4">
  <div class="col-md-3">
    <div class="card text-center p-3">
      <h5>Total Products</h5>
      <h2><?=intval($totalProducts)?></h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center p-3">
      <h5>Total Suppliers</h5>
      <h2><?=intval($totalSuppliers)?></h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center p-3">
      <h5>Processed Orders</h5>
      <h2><?=intval($totalOrders)?></h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center p-3 bg-warning">
      <h5>Low Stock Alerts</h5>
      <h2 class="text-white"><?=count($low)?></h2>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Low Stock Products</h5>
  </div>
  <div class="card-body">
    <?php if(empty($low)): ?>
      <p class="mb-0">No low stock alerts.</p>
    <?php else: ?>
      <canvas id="lowStockChart"></canvas>
      <script>
        const ctx = document.getElementById('lowStockChart');
        const lowStockData = <?= json_encode($low) ?>;
        new Chart(ctx, {
          type: 'bar',
          data: {
            labels: lowStockData.map(p => p.name),
            datasets: [{ label: 'Current Stock', data: lowStockData.map(p => p.stock), backgroundColor: 'rgba(255, 99, 132, 0.2)', borderColor: 'rgba(255, 99, 132, 1)', borderWidth: 1 }]
          },
          options: { scales: { y: { beginAtZero: true } } }
        });
      </script>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
