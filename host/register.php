<?php
session_start();
require_once "../includes/functions.php";

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_host = trim($_POST['nama_host']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $error = "Password dan konfirmasi tidak sama!";
    } else {
        $result = registerHost($nama_host, $password);

        if ($result === true) {
            $success = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
        } else {
            $error = $result; // pesan error dari function
        }
    }
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
  <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(135deg, #8f1d1d, #c72828 65%, #f7b731); min-height: 100vh; }
    .auth-card { border: 0; border-radius: 8px; box-shadow: 0 24px 70px rgba(43, 12, 12, .28); }
    .btn-success { background: #f7b731; border-color: #f7b731; color: #8f1d1d; font-weight: 800; }
    .btn-success:hover { background: #e8a923; border-color: #e8a923; color: #8f1d1d; }
    a { color: #c72828; font-weight: 700; }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-4">
      <div class="card auth-card">
        <div class="card-body p-4">
          <h3 class="text-center mb-4">Register</h3>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>

          <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Nama Host</label>
              <input type="text" name="nama_host" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Konfirmasi Password</label>
              <input type="password" name="confirm" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Register</button>
          </form>

          <p class="mt-3 text-center">
            Sudah punya akun? <a href="login.php">Login</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
