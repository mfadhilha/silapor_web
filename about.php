<?php
require_once __DIR__ . '/config/db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tentang Kami - SILAPOR</title>

<link rel="stylesheet" href="assets/css/base.css">
<link rel="stylesheet" href="assets/css/landing.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container" style="padding-top:32px;padding-bottom:48px;">

    <!-- Tentang Aplikasi -->
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h3>Tentang Aplikasi</h3>
        </div>
        <div class="card-body">
            <p style="color:var(--text-soft);line-height:1.8;margin-bottom:12px;">
                <strong style="color:var(--text);">SILAPOR</strong> adalah platform digital yang dikembangkan
                untuk memfasilitasi siswa dalam menyampaikan laporan atau pengaduan terkait
                kondisi dan permasalahan di lingkungan sekolah.
            </p>
            <p style="color:var(--text-soft);line-height:1.8;">
                Sistem ini dibangun dengan semangat transparansi dan keamanan setiap siswa
                dapat melapor secara anonim tanpa rasa khawatir, dan setiap laporan dijamin
                akan ditindaklanjuti oleh pihak sekolah.
            </p>
        </div>
    </div>

    <!-- Profil Tim -->
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h3>Pengembang</h3>
        </div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;">

                <div style="text-align:center;padding:20px;border:1px solid var(--gray);border-radius:var(--radius);">
                    <div style="width:72px;height:72px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:#fff;font-size:1.5rem;font-weight:700;">M</div>
                    <p style="font-weight:600;margin-bottom:2px;">Muhammad Fadhil Hafidlo Annabil</p>
                    <p style="font-size:0.8rem;color:var(--text-soft);">Full Stack Developer</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Visi Misi -->
    <div class="grid-2" style="margin-bottom:24px;">
        <div class="card">
            <div class="card-header">
                <h3>Visi</h3>
            </div>
            <div class="card-body">
                <p style="color:var(--text-soft);line-height:1.8;">
                    Menjadi platform pelaporan sekolah yang terpercaya, transparan, dan mudah digunakan
                    oleh seluruh warga sekolah demi menciptakan lingkungan belajar yang aman dan kondusif.
                </p>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3>Misi</h3>
            </div>
            <div class="card-body">
                <ul style="color:var(--text-soft);line-height:2;padding-left:18px;">
                    <li>Memudahkan siswa melaporkan masalah secara anonim</li>
                    <li>Mempercepat penanganan setiap laporan oleh guru</li>
                    <li>Meningkatkan transparansi tindak lanjut laporan</li>
                    <li>Menjaga keamanan dan privasi pelapor</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Kontak -->
    <div class="card">
        <div class="card-header">
            <h3>Kontak</h3>
        </div>
        <div class="card-body">
            <table style="width:auto;font-size:0.875rem;">
                <tbody>
                    <tr>
                        <td style="padding:6px 16px 6px 0;color:var(--text-soft);border:none;">Sekolah</td>
                        <td style="padding:6px 0;border:none;font-weight:500;">SMK Telkom Sidoarjo</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 16px 6px 0;color:var(--text-soft);border:none;">Alamat</td>
                        <td style="padding:6px 0;border:none;font-weight:500;">Jl. Raya Pecantingan, Sekardangan Indah, Kelurahan Sekardangan, Kecamatan Sidoarjo, Kabupaten Sidoarjo, Jawa Timur 61215 </td>
                    </tr>
                    <tr>
                        <td style="padding:6px 16px 6px 0;color:var(--text-soft);border:none;">Email</td>
                        <td style="padding:6px 0;border:none;font-weight:500;">info@silapor.sch.id</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 16px 6px 0;color:var(--text-soft);border:none;">Telepon</td>
                        <td style="padding:6px 0;border:none;font-weight:500;">+62 888 5349 112</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<footer>
    &copy; <?= date('Y') ?> <strong>SILAPOR</strong> &mdash; Sistem Laporan Sekolah
</footer>

</body>
</html>
