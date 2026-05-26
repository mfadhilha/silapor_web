<?php
require_once __DIR__ . '/../config/db.php';
requireLogin('guru');
$id_user = $_SESSION['id_user'];

$stat = $conn->prepare("
    SELECT
        COUNT(*) as total,
        SUM(status='menunggu') as menunggu,
        SUM(status='diproses') as diproses,
        SUM(status='selesai') as selesai
    FROM laporan WHERE id_penerima = ?
");
$stat->bind_param('i', $id_user);
$stat->execute();
$stats = $stat->get_result()->fetch_assoc();

$stmt = $conn->prepare("
    SELECT l.*, k.nama_kategori, k.warna
    FROM laporan l
    JOIN kategori_laporan k ON l.id_kategori = k.id_kategori
    WHERE l.id_penerima = ?
    ORDER BY l.tanggal_lapor DESC
    LIMIT 20
");
$stmt->bind_param('i', $id_user);
$stmt->execute();
$laporan_list = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$status_labels = ['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];
$filter_status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Guru - SILAPOR</title>

<link rel="stylesheet" href="../assets/css/base.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<?php include '../partials/navbar.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="sidebar-label">Menu</div>
            <a href="../guru/index.php" class="sidebar-item active">
                Dashboard
            </a>
        </div>
        <div class="sidebar-divider"></div>
        <div class="sidebar-section">
            <div class="sidebar-label">Filter Status</div>
            <a href="../guru/index.php" class="sidebar-item <?= !$filter_status ? 'active' : '' ?>">Semua Laporan</a>
            <a href="../guru/menunggu.php" class="sidebar-item">
                Menunggu
                <?php
                $c = $conn->prepare("SELECT COUNT(*) as n FROM laporan WHERE id_penerima=? AND status='menunggu'");
                $c->bind_param('i', $id_user);
                $c->execute();
                $n = $c->get_result()->fetch_assoc()['n'];
                if ($n > 0): ?>
                <span style="margin-left:auto;background:#fef3c7;color:#b45309;border-radius:100px;padding:1px 8px;font-size:0.7rem;font-weight:700;"><?= $n ?></span>
                <?php endif; ?>
            </a>
            <a href="../guru/diproses.php" class="sidebar-item">
                Diproses
                <?php
                $c = $conn->prepare("SELECT COUNT(*) as n FROM laporan WHERE id_penerima=? AND status='diproses'");
                $c->bind_param('i', $id_user);
                $c->execute();
                $n = $c->get_result()->fetch_assoc()['n'];
                if ($n > 0): ?>
                <span style="margin-left:auto;background:#fef3c7;color:#b45309;border-radius:100px;padding:1px 8px;font-size:0.7rem;font-weight:700;"><?= $n ?></span>
                <?php endif; ?>
            </a>
            <a href="../guru/selesai.php" class="sidebar-item">
                Selesai
                <?php
                $c = $conn->prepare("SELECT COUNT(*) as n FROM laporan WHERE id_penerima=? AND status='selesai'");
                $c->bind_param('i', $id_user);
                $c->execute();
                $n = $c->get_result()->fetch_assoc()['n'];
                if ($n > 0): ?>
                <span style="margin-left:auto;background:#fef3c7;color:#b45309;border-radius:100px;padding:1px 8px;font-size:0.7rem;font-weight:700;"><?= $n ?></span>
                <?php endif; ?>
            </a>
            <a href="../guru/ditolak.php" class="sidebar-item">
                ditolak
                <?php
                $c = $conn->prepare("SELECT COUNT(*) as n FROM laporan WHERE id_penerima=? AND status='ditolak'");
                $c->bind_param('i', $id_user);
                $c->execute();
                $n = $c->get_result()->fetch_assoc()['n'];
                if ($n > 0): ?>
                <span style="margin-left:auto;background:#fef3c7;color:#b45309;border-radius:100px;padding:1px 8px;font-size:0.7rem;font-weight:700;"><?= $n ?></span>
                <?php endif; ?>
            </a>
        </div>
        <div class="sidebar-divider"></div>
        <div class="sidebar-section">
            <a href="/silapor_web/logout.php" class="sidebar-item" style="color:var(--red);">
                </svg>
                Logout
            </a>
        </div>
    </aside>

    <main class="main-content">
        <div style="margin-bottom:28px;">
            <h1 style="font-size:1.6rem;margin-bottom:4px;">Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?></h1>
            <p class="text-muted">Berikut laporan yang telah masuk</p>
        </div>

        <div class="stats-grid">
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
            <div class="stat-card" style="border-top:3px solid var(--success);">
                <div class="stat-card-label">Selesai</div>
                <div class="stat-card-value"><?= $stats['selesai'] ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Daftar Laporan <?= $filter_status ? '&mdash; ' . $status_labels[$filter_status] : '' ?></h3>
            </div>
            <div class="table-wrap">
                <?php
                $where = "WHERE l.id_penerima = ?";
                $params = [$id_user];
                $types  = 'i';
                if ($filter_status) {
                    $where .= " AND l.status = ?";
                    $params[] = $filter_status;
                    $types .= 's';
                }
                $q = $conn->prepare("
                    SELECT l.*, k.nama_kategori, k.warna
                    FROM laporan l JOIN kategori_laporan k ON l.id_kategori = k.id_kategori
                    $where ORDER BY l.tanggal_lapor DESC
                ");
                $q->bind_param($types, ...$params);
                $q->execute();
                $rows = $q->get_result()->fetch_all(MYSQLI_ASSOC);
                ?>
                <?php if ($rows): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal Lapor</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><span style="font-size:0.75rem;font-weight:700;color:var(--stone);"><?= htmlspecialchars($row['kode_laporan']) ?></span></td>
                            <td style="max-width:220px;">
                                <span style="font-weight:500;"><?= htmlspecialchars($row['judul']) ?></span>
                                <?php if ($row['lokasi']): ?>
                                <br><span style="font-size:0.75rem;color:var(--stone);"><?= htmlspecialchars($row['lokasi']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="kategori-dot" style="background:<?= htmlspecialchars($row['warna']) ?>"></span>
                                <?= htmlspecialchars($row['nama_kategori']) ?>
                            </td>
                            <td style="font-size:0.85rem;"><?= date('d M Y', strtotime($row['tanggal_lapor'])) ?></td>
                            <td><span class="badge badge-<?= $row['prioritas'] ?>"><?= ucfirst($row['prioritas']) ?></span></td>
                            <td><span class="badge badge-<?= $row['status'] ?>"><?= $status_labels[$row['status']] ?></span></td>
                            <td><a href="../guru/laporan_detail.php?id=<?= $row['id_laporan'] ?>" class="btn btn-ghost btn-sm">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <h3>Belum ada laporan</h3>
                    <p>Laporan yang masuk ke kamu akan muncul di sini.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
<script src="/assets/js/main.js"></script>
</body>
</html>
