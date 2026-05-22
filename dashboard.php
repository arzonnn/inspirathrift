<?php
session_start();
require_once 'includes/functions.php';
requireAdmin();

$stats = getDashboardStats($conn);
$latestKatalog = getLatestKatalog($conn, 4);
$latestRekapan = getLatestRekapan($conn, 5);

include 'includes/header.php';
?>

<section class="hero-panel mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge text-bg-light mb-3">Dashboard Admin</span>
            <h1 class="fw-bold mb-2">Halo, <?= e($_SESSION['auth']['username']) ?>.</h1>
            <p>Pantau barang, host yang sudah live, omzet, HPP, dan estimasi keuntungan dalam satu tempat.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="modules/rekapan/rekapan.php" class="btn btn-light fw-semibold me-2">Lihat Rekapan</a>
            <a href="modules/katalog/tambah.php" class="btn btn-outline-light fw-semibold">Tambah Barang</a>
        </div>
    </div>
</section>

<section class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Total Profit</div>
            <div class="stat-value"><?= rupiah($stats['total_profit']) ?></div>
            <div class="text-muted small">Omzet dikurangi HPP</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Total Omzet</div>
            <div class="stat-value"><?= rupiah($stats['total_omzet']) ?></div>
            <div class="text-muted small">Dari semua rekapan</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Sudah Live / Sold</div>
            <div class="stat-value"><?= $stats['live_count'] ?></div>
            <div class="text-muted small">Rekapan status selesai</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Katalog & Host</div>
            <div class="stat-value"><?= $stats['total_katalog'] ?> / <?= $stats['total_host'] ?></div>
            <div class="text-muted small">Barang tersedia / host aktif</div>
        </div>
    </div>
</section>

<section class="row g-4">
    <div class="col-xl-7">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2 class="h4 section-title">Rekapan Terbaru</h2>
                    <p class="section-subtitle">Ringkasan live terakhir beserta profit per barang.</p>
                </div>
                <a href="modules/rekapan/rekapan.php" class="btn btn-sm btn-outline-primary">Kelola</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Host</th>
                            <th>Status</th>
                            <th class="text-end">Profit</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($latestRekapan && $latestRekapan->num_rows > 0): ?>
                        <?php while ($row = $latestRekapan->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= e($row['nama_barang'] ?? 'Barang tidak terhubung') ?></div>
                                    <small class="text-muted"><?= e($row['merk'] ?? '-') ?> | <?= e($row['tanggal'] ?? '-') ?></small>
                                </td>
                                <td><?= e($row['nama_host'] ?? '-') ?></td>
                                <td><span class="badge text-bg-<?= statusBadgeClass($row['status'] ?? '') ?>"><?= e($row['status'] ?? '-') ?></span></td>
                                <td class="text-end fw-semibold"><?= rupiah(($row['harga'] ?? 0) - ($row['hpp'] ?? 0)) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada rekapan.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2 class="h4 section-title">Contoh Barang</h2>
                    <p class="section-subtitle">Barang terbaru dari katalog thrift.</p>
                </div>
                <a href="modules/katalog/katalog.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="row g-3">
                <?php if ($latestKatalog && $latestKatalog->num_rows > 0): ?>
                    <?php while ($item = $latestKatalog->fetch_assoc()): ?>
                        <div class="col-6">
                            <div class="product-card">
                                <?php if (!empty($item['foto'])): ?>
                                    <img src="uploads/<?= e($item['foto']) ?>" class="product-image" alt="<?= e($item['nama_barang']) ?>">
                                <?php else: ?>
                                    <div class="product-placeholder">No Foto</div>
                                <?php endif; ?>
                                <div class="p-3">
                                    <div class="fw-semibold text-truncate"><?= e($item['nama_barang']) ?></div>
                                    <small class="text-muted d-block text-truncate"><?= e($item['merk']) ?> | Size <?= e($item['size']) ?></small>
                                    <div class="fw-bold mt-2"><?= rupiah($item['harga']) ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted py-4">Belum ada contoh barang. Tambahkan katalog dulu.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
