<?php
require_once __DIR__ . '/../inc/auth.php';
requireLogin();
require_once __DIR__ . '/../inc/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
  $stmt = $pdo->prepare('DELETE FROM suppliers WHERE id = ?');
  $stmt->execute([$_POST['delete_id']]);
  header('Location: suppliers.php'); exit;
}
$suppliers = $pdo->query('SELECT * FROM suppliers ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Suppliers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Inventory</a>
    <div class="d-flex align-items-center ms-auto">
      <a class="btn btn-outline-light btn-sm me-2" href="supplier_edit.php">Add Supplier</a>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container mt-4">
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($suppliers as $s): ?>
            <tr>
              <td><?=$s['id']?></td>
              <td><?=htmlspecialchars($s['name'])?></td>
              <td><?=htmlspecialchars($s['email'])?></td>
              <td><?=htmlspecialchars($s['phone'])?></td>
              <td>
                <a class="btn btn-sm btn-primary" href="supplier_edit.php?id=<?=$s['id']?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Delete supplier?')">
                  <input type="hidden" name="delete_id" value="<?=$s['id']?>">
                  <button class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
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
