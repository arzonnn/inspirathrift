<?php
session_start();
require_once '../../includes/functions.php';
requireAdmin();

$rekapanList = getAllRekapan($conn);
$hostList = getAllHosts($conn);
$katalogList = getAllKatalog($conn);

// Handle form submit tambah rekapan
if(isset($_POST['tambah_rekapan'])){
    $id_host = $_POST['id_host'];
    $id_katalog = $_POST['id_katalog'];
    $hpp = $_POST['hpp'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $id_admin = $_SESSION['auth']['id_admin'];

    // Upload foto
    $foto = null;
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] === 0){
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "../../uploads/" . $foto);
    }

    // Simpan ke DB
    $stmt = $conn->prepare("INSERT INTO rekapan (id_admin, id_host, id_katalog, hpp, harga, tanggal, status, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiddsss", $id_admin, $id_host, $id_katalog, $hpp, $harga, $tanggal, $status, $foto);
    $stmt->execute();
    $stmt->close();

    header("Location: rekapan.php"); // Refresh halaman
    exit;
}
?>

<?php include '../../includes/header.php';?>

<section class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 section-title">Data Rekapan</h1>
        <p class="section-subtitle">Kelola barang yang sudah live dan pantau profit per host.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahRekapanModal">
      Tambah Rekapan
    </button>
</section>

<section class="content-card">
    <div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Admin</th>
                <th>Host</th>
                <th>Barang</th>
                <th>HPP</th>
                <th>Harga</th>
                <th>Profit</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($rekapanList)): ?>
                <?php foreach($rekapanList as $row): ?>
                    <tr>
                        <td><?= e($row['id_rekapan']) ?></td>
                        <td><?= e($row['admin_name'] ?? '-') ?></td>
                        <td><?= e($row['nama_host'] ?? '-') ?></td>
                        <td>
                            <div class="fw-semibold"><?= e($row['nama_barang'] ?? '-') ?></div>
                            <small class="text-muted"><?= e($row['merk'] ?? '-') ?></small>
                        </td>
                        <td><?= rupiah($row['hpp']) ?></td>
                        <td><?= rupiah($row['harga']) ?></td>
                        <td class="fw-semibold"><?= rupiah(($row['harga'] ?? 0) - ($row['hpp'] ?? 0)) ?></td>
                        <td><?= e($row['tanggal']) ?></td>
                        <td><span class="badge text-bg-<?= statusBadgeClass($row['status'] ?? '') ?>"><?= e($row['status']) ?></span></td>
                        <td>
                            <?php if($row['foto']): ?>
                                <img src="../../uploads/<?= e($row['foto']) ?>" alt="Foto" class="thumb-sm">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit_rekapan.php?id=<?= $row['id_rekapan'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus_rekapan.php?id=<?= $row['id_rekapan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="11" class="text-center text-muted py-4">Data kosong</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
</section>

<!-- Modal Tambah Rekapan -->
<div class="modal fade" id="tambahRekapanModal" tabindex="-1" aria-labelledby="tambahRekapanModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tambahRekapanModalLabel">Tambah Rekapan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label for="id_host" class="form-label">Host</label>
              <select class="form-select" name="id_host" required>
                  <option value="">Pilih Host</option>
                  <?php foreach($hostList as $host): ?>
                      <option value="<?= $host['id_host'] ?>"><?= $host['nama_host'] ?></option>
                  <?php endforeach; ?>
              </select>
          </div>
          <div class="mb-3">
              <label for="id_katalog" class="form-label">Katalog</label>
              <select class="form-select" name="id_katalog" required>
                  <option value="">Pilih Katalog</option>
                  <?php foreach($katalogList as $katalog): ?>
                      <option value="<?= $katalog['id_katalog'] ?>"><?= $katalog['nama_barang'] ?></option>
                  <?php endforeach; ?>
              </select>
          </div>
          <div class="mb-3">
              <label for="hpp" class="form-label">HPP</label>
              <input type="number" name="hpp" class="form-control" required>
          </div>
          <div class="mb-3">
              <label for="harga" class="form-label">Harga</label>
              <input type="number" name="harga" class="form-control" required>
          </div>
          <div class="mb-3">
              <label for="tanggal" class="form-label">Tanggal</label>
              <input type="date" name="tanggal" class="form-control" required>
          </div>
          <div class="mb-3">
              <label for="status" class="form-label">Status</label>
              <select name="status" class="form-select" required>
                <option value="Live">Live</option>
                <option value="Terjual">Terjual</option>
                <option value="Pending">Pending</option>
                <option value="Batal">Batal</option>
              </select>
          </div>
          <div class="mb-3">
              <label for="foto" class="form-label">Foto</label>
              <input type="file" name="foto" class="form-control">
          </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="tambah_rekapan" class="btn btn-primary">Simpan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </form>
  </div>
</div>

<?php include '../../includes/footer.php';?>
