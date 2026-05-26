<?php
require_once __DIR__ . '/config/db.php';
if (isLoggedIn()) {
    $role = getRole();
    if ($role === 'admin') header('Location: admin/index.php');
    elseif ($role === 'guru') header('Location: guru/index.php');
    else header('Location: murid/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SILAPOR - Sistem Laporan Sekolah</title>

<link rel="stylesheet" href="assets/css/base.css">
<link rel="stylesheet" href="assets/css/landing.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>


<section class="landing-hero" style="position:relative;background-image:url('assets/img/image_gedung.jpg');background-size:cover;background-position:center;background-repeat:no-repeat;">
    <div style="position:absolute;inset:0;background:rgba(0,0,0,0.45);z-index:0;"></div>
    <div class="hero-red-block"></div>
    <div class="hero-content">
        <div>
            <span class="hero-eyebrow">Sistem Informasi Laporan</span>
            <h1 class="hero-title">Laporkan<br>Masalah<br><span>Sekolahmu.</span></h1>
            <p class="hero-desc">
                Platform pelaporan masalah sekolah yang aman, cepat, dan anonim.
                Setiap laporan langsung diterima oleh guru dan ditindaklanjuti secara transparan.
            </p>
            <div class="hero-actions">
                <a href="murid/index.php" class="btn btn-primary btn-lg">Buat Laporan</a>
                <a href="murid/cek_laporan.php" class="btn btn-ghost btn-lg" style="color:#fff;border-color:rgba(255,255,255,0.25);">Cek Status Laporan</a>
            </div>
        </div>

        <div class="hero-card">
            <div class="hero-card-feature">
                <div class="feature-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h4>Laporan Anonim</h4>
                    <p>Identitasmu sepenuhnya dilindungi. Tidak ada yang bisa melacak siapa kamu.</p>
                </div>
            </div>
            <div class="hero-card-feature">
                <div class="feature-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h4>Langsung ke Guru</h4>
                    <p>Laporan diterima langsung oleh guru yang bertanggung jawab.</p>
                </div>
            </div>
            <div class="hero-card-feature">
                <div class="feature-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h4>Bukti Foto</h4>
                    <p>Tambahkan foto sebagai bukti pendukung laporan kamu.</p>
                </div>
            </div>
            <div class="hero-card-feature">
                <div class="feature-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <h4>Pantau Status</h4>
                    <p>Lacak perkembangan laporan kamu kapan saja dengan kode unik.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="landing-section">
    <div class="container">
        <span class="section-tag">Cara Kerja</span>
        <h2 class="section-title">Semudah 4 Langkah</h2>
        <p style="max-width:480px;">Tidak perlu akun, tidak perlu login. Laporan kamu langsung masuk ke sistem secara anonim.</p>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-num" style="color:var(--red);">01</div>
                <h4 style="color:#333;">Pilih Kategori</h4>
                <p style="color:#666;">Tentukan jenis masalah yang ingin kamu laporkan, dari kerusakan fasilitas hingga perilaku siswa.</p>
            </div>
            <div class="step-card">
                <div class="step-num" style="color:var(--red);">02</div>
                <h4 style="color:#333;">Isi Detail Laporan</h4>
                <p style="color:#666;">Tulis deskripsi lengkap masalah beserta lokasi dan tanggal kejadian.</p>
            </div>
            <div class="step-card">
                <div class="step-num" style="color:var(--red);">03</div>
                <h4 style="color:#333;">Lampirkan Foto</h4>
                <p style="color:#666;">Tambahkan foto sebagai bukti pendukung agar laporan lebih kuat dan cepat ditangani.</p>
            </div>
            <div class="step-card">
                <div class="step-num" style="color:var(--red);">04</div>
                <h4 style="color:#333;">Pantau Progres</h4>
                <p style="color:#666;">Simpan kode unik yang kamu dapat dan gunakan untuk memantau status penanganan laporan.</p>
            </div>
        </div>
    </div>
</section>

<section class="landing-section">
    <div class="container" style="text-align:center;">
        <span class="section-tag" style="display:block;text-align:center;">Mulai Sekarang</span>
        <h2 class="section-title">Ada Masalah di Sekolah?</h2>
        <p class="text-muted" style="margin-bottom:28px;max-width:400px;margin-left:auto;margin-right:auto;">
            Laporan kamu adalah kontribusi nyata untuk lingkungan sekolah yang lebih baik.
        </p>
        <a href="/silapor_web/murid/index.php" class="btn btn-primary btn-lg">Buat Laporan Sekarang</a>
        <span style="display:inline-block;margin:0 16px;color:var(--stone);">atau</span>
        <a href="/silapor_web/login.php" class="btn btn-ghost btn-lg">Login sebagai Guru atau Admin</a>
    </div>
</section>

<footer>
    <div class="container">
        <p><strong>SILAPOR</strong> &mdash; Sistem Laporan Sekolah &copy; <?= date('Y') ?></p>
        <p style="margin-top:6px;">Dibuat untuk mendukung lingkungan sekolah yang lebih baik.</p>
    </div>
</footer>
</body>
</html>
