<?php
require_once __DIR__ . '/../inc/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $stmt = $pdo->prepare('SELECT u.*, r.name as role FROM users u LEFT JOIN roles r ON r.id = u.role_id WHERE username = ?');
  $stmt->execute([$username]);
  $user = $stmt->fetch();
  if ($user && password_verify($_POST['password'], $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    header('Location: dashboard.php'); exit;
  } else {
    $error = 'Invalid username or password';
  }
}
?>
<!doctype html>
<html class="h-full bg-light">
<head>
  <meta charset="utf-8"><title>Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-light">
  <div class="card p-4" style="width:380px;">
    <h3 class="mb-3">Login</h3>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <form method="post">
      <div class="mb-2"><input class="form-control" name="username" placeholder="Username" required></div>
      <div class="mb-3"><input class="form-control" name="password" type="password" placeholder="Password" required></div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
    <div class="mt-3 text-center"><a href="register.php">Register</a></div>
    <footer class="mt-4 text-center">
      <a href="javascript:history.back()" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
    </footer>
  </div>
</body>
</html>
