<?php
require_once __DIR__ . '/config/db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Informasi - SILAPOR</title>

<link rel="stylesheet" href="assets/css/base.css">
<link rel="stylesheet" href="assets/css/landing.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container" style="padding-top:32px;padding-bottom:48px;">
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h3>Tentang SILAPOR</h3>
        </div>
        <div class="card-body">
            <p style="color:var(--text-soft);line-height:1.8;">
                SILAPOR adalah sistem pelaporan masalah sekolah yang dirancang untuk memudahkan siswa
                melaporkan berbagai kendala atau permasalahan yang terjadi di lingkungan sekolah secara
                aman, cepat, dan anonim. Setiap laporan akan ditindaklanjuti oleh guru yang bertanggung jawab.
            </p>
        </div>
    </div>

    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h3>Kategori Laporan</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Prioritas</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Fasilitas</td>
                        <td>Kerusakan atau kekurangan fasilitas sekolah seperti kelas, lab, toilet, dll.</td>
                        <td><span class="badge badge-sedang">Sedang</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Keamanan</td>
                        <td>Kejadian yang mengancam keselamatan warga sekolah.</td>
                        <td><span class="badge badge-tinggi">Tinggi</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Kebersihan</td>
                        <td>Masalah kebersihan lingkungan sekolah.</td>
                        <td><span class="badge badge-rendah">Rendah</span></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Perundungan</td>
                        <td>Laporan tindakan bullying atau perundungan antar siswa.</td>
                        <td><span class="badge badge-tinggi">Tinggi</span></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Pembelajaran</td>
                        <td>Kendala dalam proses belajar mengajar di kelas.</td>
                        <td><span class="badge badge-sedang">Sedang</span></td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>Lainnya</td>
                        <td>Laporan yang tidak termasuk dalam kategori di atas.</td>
                        <td><span class="badge badge-rendah">Rendah</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Alur Penanganan Laporan</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tahap</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Estimasi Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><span class="badge badge-menunggu">Menunggu</span></td>
                        <td>Laporan masuk dan menunggu ditinjau oleh guru.</td>
                        <td>1 × 24 jam</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><span class="badge badge-diproses">Diproses</span></td>
                        <td>Laporan sedang ditindaklanjuti oleh guru yang bertanggung jawab.</td>
                        <td>1–3 hari kerja</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><span class="badge badge-selesai">Selesai</span></td>
                        <td>Laporan telah selesai ditangani.</td>
                        <td>—</td>
                    </tr>
                    <tr>
                        <td>—</td>
                        <td><span class="badge badge-ditolak">Ditolak</span></td>
                        <td>Laporan ditolak karena tidak memenuhi syarat atau tidak valid.</td>
                        <td>—</td>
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
