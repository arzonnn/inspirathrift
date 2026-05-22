<?php
session_start();
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang   = $_POST['nama_barang'];
    $merk          = $_POST['merk'];
    $harga         = $_POST['harga'];
    $size          = $_POST['size'];

    $fotoFile = null; // default kalau tidak upload foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fotoFile = time() . '_' . basename($_FILES['foto']['name']);
        $targetFile = $uploadDir . $fotoFile;

        move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile);
    }

    // Simpan data ke DB termasuk nama file foto
    tambahKatalog($conn, $nama_barang, $merk, $harga, $size, $fotoFile);

    header("Location: katalog.php?msg=success");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Katalog</title>
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Tambah Katalog</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Merk</label>
            <input type="text" name="merk" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga Barang</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Size</label>
            <input type="text" name="size" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Foto (opsional)</label>
            <input type="file" name="foto" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="katalog.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
