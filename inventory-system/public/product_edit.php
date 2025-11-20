<?php
$id = $_GET['id'] ?? null;
$title = $id ? 'Edit Product' : 'Add Product';
require_once __DIR__ . '/../inc/auth.php';
requireLogin();
require_once __DIR__ . '/../inc/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!empty($_POST['id'])) {
    $stmt = $pdo->prepare('UPDATE products SET supplier_id=?, sku=?, name=?, description=?, price=?, stock=?, min_stock=? WHERE id=?');
    $stmt->execute([$_POST['supplier_id']?:null, $_POST['sku'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock'], $_POST['min_stock'], $_POST['id']]);
  } else {
    $stmt = $pdo->prepare('INSERT INTO products (supplier_id, sku, name, description, price, stock, min_stock) VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([$_POST['supplier_id']?:null, $_POST['sku'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock'], $_POST['min_stock']]);
  }
  header('Location: products.php?success=1'); exit;
}

$product = null;
if ($id) {
  $product = $pdo->prepare('SELECT * FROM products WHERE id = ?');
  $product->execute([$id]);
  $product = $product->fetch();
}

$suppliers = $pdo->query('SELECT * FROM suppliers')->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<h1 class="mb-4"><?= $product ? 'Edit' : 'Add' ?> Product</h1>

<div class="card">
  <div class="card-body">
    <form method="post">
      <input type="hidden" name="id" value="<?= $product['id'] ?? '' ?>">
      <div class="row">
        <div class="col-md-8">
          <div class="mb-3"><label class="form-label">Name*</label><input class="form-control" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" required></div>
          <div class="mb-3"><label class="form-label">SKU*</label><input class="form-control" name="sku" value="<?= htmlspecialchars($product['sku'] ?? '') ?>" required></div>
          <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="5"><?= htmlspecialchars($product['description'] ?? '') ?></textarea></div>
        </div>
        <div class="col-md-4">
          <div class="mb-3"><label class="form-label">Supplier</label><select class="form-select" name="supplier_id"><option value="">-- none --</option><?php foreach($suppliers as $s): ?><option value="<?=$s['id']?>" <?=isset($product['supplier_id']) && $product['supplier_id']==$s['id']? 'selected':''?>><?=htmlspecialchars($s['name'])?></option><?php endforeach; ?></select></div>
          <div class="mb-3"><label class="form-label">Price*</label><input class="form-control" name="price" type="number" step="0.01" value="<?= htmlspecialchars($product['price'] ?? '0.00') ?>" required></div>
          <div class="mb-3"><label class="form-label">Stock*</label><input class="form-control" name="stock" type="number" value="<?= htmlspecialchars($product['stock'] ?? 0) ?>" required></div>
          <div class="mb-3"><label class="form-label">Min Stock*</label><input class="form-control" name="min_stock" type="number" value="<?= htmlspecialchars($product['min_stock'] ?? 5) ?>" required></div>
        </div>
      </div>
      <hr>
      <button class="btn btn-primary" type="submit">Save</button>
      <a href="javascript:history.back()" class="btn btn-secondary">Back</a>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
