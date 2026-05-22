<?php
session_start();
require_once '../includes/functions.php';
requireHost();

$idHost = (int) $_SESSION['host']['id_host'];
$namaHost = $_SESSION['host']['nama_host'];
$rekapanResult = getRekapanByHost($conn, $idHost);

$rekapan = [];
$totalBarang = 0;
$totalOmzet = 0;
$totalHpp = 0;
$liveCount = 0;

while ($row = $rekapanResult->fetch_assoc()) {
    $rekapan[] = $row;
    $totalBarang++;
    $totalOmzet += (float) ($row['harga'] ?? 0);
    $totalHpp += (float) ($row['hpp'] ?? 0);

    if (in_array(strtolower((string) ($row['status'] ?? '')), ['live', 'sold', 'terjual', 'selesai'], true)) {
        $liveCount++;
    }
}

$totalProfit = $totalOmzet - $totalHpp;

include '../includes/header.php';
?>

<section class="hero-panel mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge text-bg-warning mb-3">Dashboard Host</span>
            <h1 class="fw-bold mb-2">Halo, <?= e($namaHost) ?>.</h1>
            <p>Ini ringkasan barang yang sudah direkap untuk live kamu, termasuk omzet dan estimasi profit.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="../logout.php" class="btn btn-light fw-semibold">Logout</a>
        </div>
    </div>
</section>

<section class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Total Barang</div>
            <div class="stat-value"><?= $totalBarang ?></div>
            <div class="text-muted small">Barang masuk rekapan</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Sudah Live / Sold</div>
            <div class="stat-value"><?= $liveCount ?></div>
            <div class="text-muted small">Status selesai/live</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Total Omzet</div>
            <div class="stat-value"><?= rupiah($totalOmzet) ?></div>
            <div class="text-muted small">Akumulasi harga jual</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Estimasi Profit</div>
            <div class="stat-value"><?= rupiah($totalProfit) ?></div>
            <div class="text-muted small">Omzet dikurangi HPP</div>
        </div>
    </div>
</section>

<section class="content-card">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h2 class="h4 section-title">Rekapan Saya</h2>
            <p class="section-subtitle">Daftar barang yang ditugaskan atau sudah live di akun host ini.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">HPP</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Profit</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rekapan)): ?>
                    <?php foreach ($rekapan as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($row['nama_barang'] ?? 'Barang tidak terhubung') ?></div>
                                <small class="text-muted"><?= e($row['merk'] ?? '-') ?></small>
                            </td>
                            <td><?= e($row['tanggal'] ?? '-') ?></td>
                            <td><span class="badge text-bg-<?= statusBadgeClass($row['status'] ?? '') ?>"><?= e($row['status'] ?? '-') ?></span></td>
                            <td class="text-end"><?= rupiah($row['hpp'] ?? 0) ?></td>
                            <td class="text-end"><?= rupiah($row['harga'] ?? 0) ?></td>
                            <td class="text-end fw-semibold"><?= rupiah(($row['harga'] ?? 0) - ($row['hpp'] ?? 0)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada rekapan untuk host ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
