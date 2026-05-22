<?php
session_start();
require_once "../includes/functions.php"; // ✅ FIX PATH

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_host = trim($_POST['nama_host'] ?? '');
    $password = $_POST['password'];

    if (loginHost($nama_host, $password)) {
        header("Location: ../host/host.php"); // ✅ FIX PATH REDIRECT
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?> 

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Host</title>

   <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
   <style>
    body { background: linear-gradient(135deg, #8f1d1d, #c72828 65%, #f7b731); min-height: 100vh; }
    .auth-card { border: 0; border-radius: 8px; box-shadow: 0 24px 70px rgba(43, 12, 12, .28); }
    .btn-primary { background: #c72828; border-color: #c72828; font-weight: 700; }
    .btn-primary:hover { background: #8f1d1d; border-color: #8f1d1d; }
    a { color: #c72828; font-weight: 700; }
   </style>
</head>

<body>

<div class="container py-5">
  <div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-4">

      <div class="card auth-card">
        <div class="card-body p-4">

          <h3 class="text-center mb-4">Login Host</h3>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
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

            <button type="submit" class="btn btn-primary w-100">Login</button>
          </form>

          <!-- ✅ FIX HTML -->
          <p class="mt-3 text-center">
            Belum punya akun? <a href="register.php">Daftar Dulu!</a>
          </p>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- ✅ JS Bootstrap -->
<script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>
