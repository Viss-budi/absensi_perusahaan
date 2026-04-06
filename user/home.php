<div class="container mt-4">

    <!-- WELCOME -->
    <div class="welcome-box mb-4">
        <h4>Halo, <?= $user['nama'] ?> 👋</h4>
        <p class="mb-1">Divisi: <?= $user['nama_divisi'] ?? '-' ?></p>

        <?php if ($sudah_absen): ?>
            <span class="badge bg-success status-badge">
                <i class="bi bi-check-circle"></i> Sudah Absen Hari Ini
            </span>
        <?php else: ?>
            <span class="badge bg-danger status-badge">
                <i class="bi bi-exclamation-circle"></i> Belum Absen Hari Ini
            </span>
        <?php endif; ?>
    </div>

    <!-- MENU -->
    <div class="row g-4">

        <div class="col-md-4">
            <a href="dashboard_user.php?menu=home" class="text-decoration-none text-dark">
                <div class="card menu-card shadow">
                    <i class="bi bi-house text-primary"></i>
                    <h5 class="mt-2">Home</h5>
                    <small class="text-muted">Halaman utama</small>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="dashboard_user.php?menu=absen" class="text-decoration-none text-dark">
                <div class="card menu-card shadow">
                    <i class="bi bi-qr-code-scan text-success"></i>
                    <h5 class="mt-2">Absen</h5>
                    <small class="text-muted">Scan / input token</small>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="dashboard_user.php?menu=riwayat" class="text-decoration-none text-dark">
                <div class="card menu-card shadow">
                    <i class="bi bi-clock-history text-info"></i>
                    <h5 class="mt-2">Riwayat</h5>
                    <small class="text-muted">Lihat absensi</small>
                </div>
            </a>
        </div>

    </div>