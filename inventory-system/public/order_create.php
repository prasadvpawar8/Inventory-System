<?php
require_once __DIR__ . '/../inc/auth.php';
requireLogin();
require_once __DIR__ . '/../inc/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $items = $_POST['items_json'];
  $stmt = $pdo->prepare("CALL sp_process_order(:cust, :items, @out_id)");
  $stmt->bindParam(':cust', $_POST['customer_name']);
  $stmt->bindParam(':items', $items);
  $stmt->execute();
  // fetch out parameter
  $row = $pdo->query('SELECT @out_id as order_id')->fetch();
  header('Location: orders.php'); exit;
}
$products = $pdo->query('SELECT id, name, stock, price FROM products')->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card">
    <div class="card-body">
      <h4>New Order</h4>
      <form method="post" onsubmit="prepareItems();">
        <div class="mb-2"><input class="form-control" name="customer_name" placeholder="Customer name" required></div>
        <div id="items"></div>
        <button type="button" class="btn btn-sm btn-secondary mb-2" onclick="addRow()">Add Item</button>
        <input type="hidden" name="items_json" id="items_json">
        <button type="submit" class="btn btn-primary">Submit Order</button>
        <a href="javascript:history.back()" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </div>
</div>
<script>
function addRow(){
  const rows = document.getElementById('items');
  const div = document.createElement('div');
  div.className = 'd-flex gap-2 mb-2';
  div.innerHTML = `
    <select class='form-select prod' style='max-width:300px;'>
      <?php foreach($products as $p): ?>
        <option value='<?=$p['id']?>' data-price='<?=$p['price']?>'><?=htmlspecialchars($p['name'])?> (stock: <?=$p['stock']?>)</option>
      <?php endforeach; ?>
    </select>
    <input class='form-control qty' type='number' value='1' min='1' style='max-width:120px;'>
    <button type='button' class='btn btn-danger' onclick='this.parentElement.remove()'>Remove</button>
  `;
  rows.appendChild(div);
}
addRow();
function prepareItems(){
  const arr = [];
  document.querySelectorAll('#items .d-flex').forEach(r=>{
    const prod = r.querySelector('.prod').value;
    const qty = parseInt(r.querySelector('.qty').value)||1;
    arr.push({product_id:parseInt(prod), qty:qty});
  });
  document.getElementById('items_json').value = JSON.stringify(arr);
}
</script>
</body>
</html>
