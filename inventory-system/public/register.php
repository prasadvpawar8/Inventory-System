<?php
require_once __DIR__ . '/../inc/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_id = 2; // staff by default
    $stmt = $pdo->prepare('INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)');
    $stmt->execute([$username, $email, $password, $role_id]);
    header('Location: login.php'); exit;
}
?>
<!doctype html>
<html class="h-full bg-light">
<head>
  <meta charset="utf-8"><title>Register</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-light">
  <div class="card p-4" style="width:420px;">
    <h3 class="mb-3">Register</h3>
    <form method="post">
      <div class="mb-2"><input class="form-control" name="username" placeholder="Username" required></div>
      <div class="mb-2"><input class="form-control" name="email" placeholder="Email" type="email"></div>
      <div class="mb-3"><input class="form-control" name="password" placeholder="Password" type="password" required></div>
      <button class="btn btn-success w-100">Register</button>
    </form>
    <div class="mt-3 text-center"><a href="login.php">Already have account? Login</a></div>
    <footer class="mt-4 text-center">
      <a href="javascript:history.back()" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
    </footer>
  </div>
</body>
</html>
