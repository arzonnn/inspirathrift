<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspirathrift</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        :root {
            --red: #c72828;
            --red-dark: #8f1d1d;
            --yellow: #f7b731;
            --cream: #fff8ed;
            --ink: #251513;
            --muted: #7a625d;
        }

        body {
            background:
                linear-gradient(135deg, rgba(199, 40, 40, .95), rgba(143, 29, 29, .92)),
                radial-gradient(circle at top right, rgba(247, 183, 49, .9), transparent 34%);
            color: var(--ink);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            min-height: 100vh;
        }

        .landing {
            min-height: 100vh;
            padding: 32px 0;
        }

        .brand-mark {
            background: var(--yellow);
            border-radius: 8px;
            color: var(--red-dark);
            display: inline-flex;
            font-weight: 900;
            letter-spacing: .4px;
            padding: 10px 14px;
        }

        .hero-title {
            color: #fff;
            font-size: clamp(2.25rem, 5vw, 4.7rem);
            font-weight: 900;
            letter-spacing: 0;
            line-height: 1;
        }

        .hero-copy {
            color: rgba(255, 255, 255, .84);
            font-size: 1.1rem;
            max-width: 620px;
        }

        .login-panel {
            background: #fff;
            border: 1px solid rgba(255,255,255,.45);
            border-radius: 8px;
            box-shadow: 0 24px 70px rgba(43, 12, 12, .28);
            padding: 26px;
        }

        .choice-card {
            border: 1px solid #f0d5c4;
            border-radius: 8px;
            padding: 18px;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .choice-card:hover {
            box-shadow: 0 14px 35px rgba(199, 40, 40, .13);
            transform: translateY(-2px);
        }

        .btn-main {
            background: var(--red);
            border-color: var(--red);
            color: #fff;
            font-weight: 700;
        }

        .btn-main:hover {
            background: var(--red-dark);
            border-color: var(--red-dark);
            color: #fff;
        }

        .btn-host {
            background: var(--yellow);
            border-color: var(--yellow);
            color: var(--red-dark);
            font-weight: 800;
        }

        .btn-host:hover {
            background: #e8a923;
            border-color: #e8a923;
            color: var(--red-dark);
        }

        .metric {
            border-left: 4px solid var(--yellow);
            color: #fff;
            padding-left: 14px;
        }

        .metric strong {
            display: block;
            font-size: 1.45rem;
            line-height: 1.1;
        }

        .metric span {
            color: rgba(255,255,255,.76);
            font-size: .92rem;
        }
    </style>
</head>
<body>
    <main class="landing d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="brand-mark mb-4">INSPIRATHRIFT</div>
                    <h1 class="hero-title mb-4">Kelola thrift live dengan rapi dan cepat.</h1>
                    <p class="hero-copy mb-4">
                        Pantau katalog barang, rekapan host, harga jual, HPP, dan profit dalam satu sistem yang lebih jelas untuk admin maupun host.
                    </p>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="metric">
                                <strong>Katalog</strong>
                                <span>Barang siap live</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="metric">
                                <strong>Host</strong>
                                <span>Rekapan per akun</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="metric">
                                <strong>Profit</strong>
                                <span>Hitung otomatis</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <section class="login-panel">
                        <h2 class="h4 fw-bold mb-2">Masuk ke Sistem</h2>
                        <p class="text-muted mb-4">Pilih akses sesuai role kamu.</p>

                        <div class="d-grid gap-3">
                            <div class="choice-card">
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                    <div>
                                        <h3 class="h5 fw-bold mb-1">Admin</h3>
                                        <p class="text-muted small mb-0">Kelola katalog, rekapan host, dan total keuntungan.</p>
                                    </div>
                                </div>
                                <a href="login.php" class="btn btn-main w-100">Login Admin</a>
                            </div>

                            <div class="choice-card">
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                    <div>
                                        <h3 class="h5 fw-bold mb-1">Host</h3>
                                        <p class="text-muted small mb-0">Lihat dashboard live dan rekapan barang milik host.</p>
                                    </div>
                                </div>
                                <a href="host/login.php" class="btn btn-host w-100">Login Host</a>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
