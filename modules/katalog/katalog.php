<?php
session_start();
require_once '../../includes/functions.php';

// PROSES EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_katalog'])) {
    $id           = $_POST['id_katalog'];
    $nama_barang  = $_POST['nama_barang'];
    $merk         = $_POST['merk'];
    $harga        = $_POST['harga'];
    $size         = $_POST['size'];

    $fotoFile = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fotoFile = time() . '_' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $fotoFile);
    }

    editKatalog($conn, $id, $nama_barang, $merk, $harga, $size, $fotoFile);
    header("Location: katalog.php?msg=updated");
    exit;
}

// Ambil data katalog
$result = getAllKatalog($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Katalog Inspirathrift</title>
<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php include '../../includes/header.php';?>

<div class="container mt-4">
    <h2>Katalog</h2>
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Katalog</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Barang</th>
                <th>Merk</th>
                <th>Size</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): $no=1; ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php if(!empty($row['foto'])): ?>
                        <img src="../../uploads/<?= htmlspecialchars($row['foto']) ?>" width="50">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                <td><?= htmlspecialchars($row['merk']) ?></td>
                <td><?= htmlspecialchars($row['size']) ?></td>
                <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
                <td>
                    <!-- Tombol Lihat Foto -->
                    <?php if(!empty($row['foto'])): ?>
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#fotoModal<?= $row['id_katalog'] ?>">Lihat</button>
                    <?php endif; ?>
                    <!-- Tombol Edit -->
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id_katalog'] ?>">Edit</button>
                    <!-- Tombol Hapus -->
                    <a href="hapus.php?id=<?= $row['id_katalog'] ?>" 
                       class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    <!-- Tombol Kontak WhatsApp -->
                    <a href="https://wa.me/6285198553147?text=Halo,%20saya%20tertarik%20dengan%20produk%20ID<?= $row['id_katalog'] ?>%20(<?= urlencode($row['nama_barang']) ?>,%20<?= urlencode($row['merk'])?>)%20Apakah%20Produk%20nya%20masih%20ada?" 
                    target="_blank" class="btn btn-sm btn-success">Kontak</a>

                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" class="text-center">Belum ada data katalog</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- MODAL EDIT & FOTO -->
<?php if($result->num_rows > 0): ?>
    <?php $result->data_seek(0); while($row = $result->fetch_assoc()): ?>
    
    <!-- Modal Edit -->
    <div class="modal fade" id="editModal<?= $row['id_katalog'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="edit_katalog" value="1">
                    <input type="hidden" name="id_katalog" value="<?= $row['id_katalog'] ?>">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit <?= htmlspecialchars($row['nama_barang']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($row['nama_barang']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Merk</label>
                            <input type="text" name="merk" class="form-control" value="<?= htmlspecialchars($row['merk']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="number" name="harga" class="form-control" value="<?= $row['harga'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Size</label>
                            <input type="text" name="size" class="form-control" value="<?= htmlspecialchars($row['size']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Foto (opsional)</label>
                            <input type="file" name="foto" class="form-control">
                            <?php if(!empty($row['foto'])): ?>
                                <img src="../../uploads/<?= htmlspecialchars($row['foto']) ?>" width="100" class="mt-2">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Lihat Foto -->
    <?php if(!empty($row['foto'])): ?>
    <div class="modal fade" id="fotoModal<?= $row['id_katalog'] ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= htmlspecialchars($row['nama_barang']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="../../uploads/<?= htmlspecialchars($row['foto']) ?>" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php endwhile; ?>
<?php endif; ?>

<?php include '../../includes/footer.php';?>
<script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
