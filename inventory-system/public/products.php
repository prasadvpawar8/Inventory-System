<?php
$title = 'Products';
require_once __DIR__ . '/../inc/auth.php';
requireLogin();
require_once __DIR__ . '/../inc/db.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
  $productId = $_POST['delete_id'];
  // Check if the product is in any order
  $stmt = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = ?');
  $stmt->execute([$productId]);
  $count = $stmt->fetchColumn();

  if ($count > 0) {
    $error = "Cannot delete this product because it is associated with existing orders. Please remove it from all orders before deleting.";
  } else {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$productId]);
    header('Location: products.php'); exit;
  }
}

$products = $pdo->query('SELECT p.*, s.name as supplier_name FROM products p LEFT JOIN suppliers s ON s.id = p.supplier_id ORDER BY p.id DESC')->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1>Products</h1>
  <a href="product_edit.php" class="btn btn-primary ms-auto"><i class="bi bi-plus-circle-fill me-2"></i>Add Product</a>
</div>

<?php if ($error): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($error) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <table class="table table-bordered table-striped">
      <thead><tr><th>ID</th><th>SKU</th><th>Name</th><th>Supplier</th><th>Stock</th><th>Min</th><th>Price</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($products as $p): ?>
          <tr>
            <td><?=$p['id']?></td>
            <td><?=htmlspecialchars($p['sku'])?></td>
            <td><?=htmlspecialchars($p['name'])?></td>
            <td><?=htmlspecialchars($p['supplier_name'])?></td>
            <td><?=$p['stock']?></td>
            <td><?=$p['min_stock']?></td>
            <td><?=number_format($p['price'], 2)?></td>
            <td>
              <a class="btn btn-sm btn-primary" href="product_edit.php?id=<?=$p['id']?>">Edit</a>
              <form method="post" style="display:inline" onsubmit="return confirm('Delete product?')">
                <input type="hidden" name="delete_id" value="<?=$p['id']?>">
                <button class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
