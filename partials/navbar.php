<?php
$role = $_SESSION['role'] ?? null;
$nama = $_SESSION['nama'] ?? '';
 
$dashboardLink = '#';
if ($role === 'admin') $dashboardLink = '../admin/index.php';
elseif ($role === 'guru') $dashboardLink = '../guru/index.php';
elseif ($role === 'murid') $dashboardLink = '../murid/index.php';
?>
<nav class="navbar">
    <div class="navbar-inner">
        <a href="/" class="navbar-brand">
            <img src="../assets/img/logo-placeholder.png" alt="Logo" onerror="this.style.display='none'">
            <span class="navbar-brand-text">SI<span>LAPOR</span></span>
        </a>
 
        <?php if ($role): ?>
        <ul class="navbar-nav">
            <li><a href="<?= $dashboardLink ?>">Dashboard</a></li>
            <?php if ($role === 'murid'): ?>
            <li><a href="/silapor_web/murid/index.php">Buat Laporan</a></li>
            <li><a href="/silapor_web/murid/cek_laporan.php">Cek Laporan</a></li>
            <?php endif; ?>
            <?php if ($role === 'admin'): ?>
            <li><a href="/silapor_web/admin/users.php">Pengguna</a></li>
            <li><a href="/silapor_web/admin/kategori.php">Kategori</a></li>
            <li><a href="/silapor_web/admin/laporan.php">Semua Laporan</a></li>
            <?php endif; ?>
        </ul>
        <div class="navbar-user">
            <span class="navbar-user-name"><?= htmlspecialchars($nama) ?></span>
            <a href="/silapor_web/logout.php" class="btn btn-ghost btn-sm">Logout</a>
        </div>
        <?php else: ?>
        <ul class="navbar-nav">
            <li><a href="/silapor_web/index.php">Dashboard</a></li>
            <li><a href="/silapor_web/informasi.php">Informasi</a></li>
            <li><a href="/silapor_web/about.php">Tentang</a></li>
        </ul>
        <a href="/silapor_web/login.php" class="btn btn-primary btn-sm">Login</a>
        <?php endif; ?>
    </div>
</nav>