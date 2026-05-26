<?php
require_once __DIR__ . '/../config/db.php';
requireLogin('admin');

$stats = $conn->query("
    SELECT
        COUNT(*) as total,
        SUM(status='menunggu') as menunggu,
        SUM(status='diproses') as diproses,
        SUM(status='selesai') as selesai,
        SUM(status='ditolak') as ditolak
    FROM laporan
")->fetch_assoc();

$total_users = $conn->query("SELECT COUNT(*) as n FROM users WHERE is_active=1")->fetch_assoc()['n'];
$total_guru  = $conn->query("SELECT COUNT(*) as n FROM users u JOIN roles r ON u.id_role=r.id_role WHERE r.nama_role='guru' AND u.is_active=1")->fetch_assoc()['n'];

$laporan_list = $conn->query("
    SELECT l.*, k.nama_kategori, k.warna, u.nama as nama_penerima
    FROM laporan l
    JOIN kategori_laporan k ON l.id_kategori = k.id_kategori
    LEFT JOIN users u ON l.id_penerima = u.id_user
    ORDER BY l.tanggal_lapor DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

$status_labels = ['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - SILAPOR</title>

<link rel="stylesheet" href="../assets/css/base.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<?php include '../partials/navbar.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="sidebar-label">Admin Panel</div>
            <a href="/silapor_web/admin/index.php" class="sidebar-item active">
                Dashboard
            </a>
            <a href="/silapor_web/admin/laporan.php" class="sidebar-item">
                Semua Laporan
            </a>
            <a href="/silapor_web/admin/users.php" class="sidebar-item">
                Manajemen User
            </a>
            <a href="/silapor_web/admin/kategori.php" class="sidebar-item">
                Kategori
            </a>
        </div>
        <div class="sidebar-divider"></div>
        <div class="sidebar-section">
            <a href="../logout.php" class="sidebar-item" style="color:var(--red);">
                Logout
            </a>
        </div>
    </aside>

    <main class="main-content">
        <div style="margin-bottom:28px;">
            <h1 style="font-size:1.6rem;margin-bottom:4px;">Dashboard Administrator</h1>
            <p class="text-muted">Pantau semua aktivitas laporan di seluruh sistem.</p>
        </div>

        <div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(140px,1fr));">
            <div class="stat-card stat-card-accent">
                <div class="stat-card-label">Total Laporan</div>
                <div class="stat-card-value"><?= $stats['total'] ?></div>
            </div>
            <div class="stat-card" style="border-top:3px solid #f59e0b;">
                <div class="stat-card-label">Menunggu</div>
                <div class="stat-card-value"><?= $stats['menunggu'] ?></div>
            </div>
            <div class="stat-card" style="border-top:3px solid #CBCBCB;">
                <div class="stat-card-label">Diproses</div>
                <div class="stat-card-value"><?= $stats['diproses'] ?></div>
            </div>
            <div class="stat-card" style="border-top:3px solid #6FAF4F;">
                <div class="stat-card-label">Selesai</div>
                <div class="stat-card-value"><?= $stats['selesai'] ?></div>
            </div>
            <div class="stat-card" style="border-top:3px solid #ef4444;">
                <div class="stat-card-label">Ditolak</div>
                <div class="stat-card-value"><?= $stats['ditolak'] ?></div>
            </div>
            <div class="stat-card" style="border-top:3px solid #3b82f6;">
                <div class="stat-card-label">Pengguna Aktif</div>
                <div class="stat-card-value"><?= $total_users ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Laporan Terbaru</h3>
                <a href="/silapor_web/admin/laporan.php" class="btn btn-ghost btn-sm">Lihat Semua</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Penerima</th>
                            <th>Tanggal</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($laporan_list as $row): ?>
                        <tr>
                            <td><span style="font-size:0.75rem;font-weight:700;color:var(--stone);"><?= htmlspecialchars($row['kode_laporan']) ?></span></td>
                            <td style="max-width:200px;font-weight:500;"><?= htmlspecialchars($row['judul']) ?></td>
                            <td>
                                <span class="kategori-dot" style="background:<?= htmlspecialchars($row['warna']) ?>"></span>
                                <?= htmlspecialchars($row['nama_kategori']) ?>
                            </td>
                            <td><?= htmlspecialchars($row['nama_penerima'] ?? '-') ?></td>
                            <td style="font-size:0.85rem;"><?= date('d M Y', strtotime($row['tanggal_lapor'])) ?></td>
                            <td><span class="badge badge-<?= $row['prioritas'] ?>"><?= ucfirst($row['prioritas']) ?></span></td>
                            <td><span class="badge badge-<?= $row['status'] ?>"><?= $status_labels[$row['status']] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<script src="/assets/js/main.js"></script>
</body>
</html>
