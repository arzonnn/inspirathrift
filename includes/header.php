<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

$role = currentUserRole();
$username = $_SESSION['auth']['username'] ?? $_SESSION['host']['nama_host'] ?? 'Guest';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inspirathrift</title>
  <link rel="stylesheet" href="<?= $base_url ?>assets/css/bootstrap.min.css">
  <style>
    :root {
      --ink: #251513;
      --muted: #7a625d;
      --line: #f0d5c4;
      --soft: #fff7e5;
      --brand: #c72828;
      --brand-dark: #8f1d1d;
      --accent: #f7b731;
    }

    body {
      background: #fff8ed;
      color: var(--ink);
      font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
    }

    .app-navbar {
      background: #ffffff;
      border-bottom: 1px solid var(--line);
    }

    .navbar-brand {
      color: var(--brand) !important;
      font-weight: 800;
      letter-spacing: .2px;
    }

    .nav-link {
      color: #5f433e;
      font-weight: 600;
    }

    .nav-link:hover,
    .nav-link.active {
      color: var(--brand);
    }

    .page-shell {
      padding-top: 28px;
      padding-bottom: 40px;
    }

    .hero-panel {
      background: linear-gradient(135deg, #8f1d1d 0%, #c72828 58%, #f7b731 135%);
      border-radius: 8px;
      color: #fff;
      padding: 28px;
      box-shadow: 0 18px 45px rgba(143, 29, 29, .18);
    }

    .hero-panel p {
      color: rgba(255,255,255,.82);
      margin-bottom: 0;
    }

    .stat-card,
    .content-card,
    .product-card {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 8px;
      box-shadow: 0 12px 32px rgba(143, 29, 29, .08);
    }

    .stat-card {
      padding: 18px;
      height: 100%;
    }

    .stat-label {
      color: var(--muted);
      font-size: .86rem;
      font-weight: 700;
      text-transform: uppercase;
    }

    .stat-value {
      color: var(--ink);
      font-size: 1.55rem;
      font-weight: 800;
      margin-top: 6px;
    }

    .content-card {
      padding: 20px;
    }

    .product-card {
      overflow: hidden;
      height: 100%;
    }

    .product-image {
      aspect-ratio: 4 / 3;
      background: var(--soft);
      object-fit: cover;
      width: 100%;
    }

    .product-placeholder {
      align-items: center;
      aspect-ratio: 4 / 3;
      background: var(--soft);
      color: var(--muted);
      display: flex;
      font-weight: 700;
      justify-content: center;
    }

    .table thead th {
      background: #8f1d1d;
      color: #fff;
      border-color: #8f1d1d;
    }

    .btn-primary {
      background: var(--brand);
      border-color: var(--brand);
    }

    .btn-primary:hover {
      background: var(--brand-dark);
      border-color: var(--brand-dark);
    }

    .btn-outline-primary {
      border-color: var(--brand);
      color: var(--brand);
    }

    .btn-outline-primary:hover {
      background: var(--brand);
      border-color: var(--brand);
    }

    .thumb-sm {
      border-radius: 6px;
      height: 54px;
      object-fit: cover;
      width: 54px;
    }

    .section-title {
      font-weight: 800;
      margin-bottom: 6px;
    }

    .section-subtitle {
      color: var(--muted);
      margin-bottom: 0;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg app-navbar shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="<?= $base_url ?>dashboard.php">Inspirathrift</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <?php if ($role === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>modules/katalog/katalog.php">Katalog</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>modules/rekapan/rekapan.php">Rekapan</a></li>
        <?php elseif ($role === 'host'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>host/host.php">Rekapan Saya</a></li>
        <?php endif; ?>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
            <?= e($username) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php if ($role === 'admin'): ?>
              <li><a class="dropdown-item" href="<?= $base_url ?>modules/profil/profil.php">Profil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= $base_url ?>logout.php">Logout</a></li>
            <?php elseif ($role === 'host'): ?>
              <li><a class="dropdown-item text-danger" href="<?= $base_url ?>logout.php">Logout</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="<?= $base_url ?>login.php">Login Admin</a></li>
              <li><a class="dropdown-item" href="<?= $base_url ?>host/login.php">Login Host</a></li>
            <?php endif; ?>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<main class="container page-shell">
