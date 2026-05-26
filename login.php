<?php
require_once __DIR__ . '/config/db.php';
if (isLoggedIn()) {
    header('Location: /');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT u.*, r.nama_role FROM users u JOIN roles r ON u.id_role = r.id_role WHERE u.username = ? AND u.is_active = 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['nama_role'];

            if ($user['nama_role'] === 'admin') header('Location: admin/index.php');
            elseif ($user['nama_role'] === 'guru') header('Location: guru/index.php');
            else header('Location: murid/index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    } else {
        $error = 'Mohon isi semua kolom.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - SILAPOR</title>

<link rel="stylesheet" href="assets/css/base.css">
<link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
<div class="login-wrap">
    <div class="login-left">
        <div class="login-logo">
            <img src="assets/img/logo-placeholder.png" alt="Logo" onerror="this.style.display='none'">
            <span class="login-logo-text">SI<span>LAPOR</span></span>
        </div>
        <h2 class="login-tagline">Portal Guru<br>&amp; <span>Administrator</span></h2>
        <p class="login-sub">Login untuk melihat laporan yang masuk, menindaklanjuti setiap laporan, dan memantau kondisi sekolah secara keseluruhan.</p>
    </div>

    <div class="login-right">
        <div style="max-width:380px;width:100%">
            <h1 class="login-form-title">Masuk ke Sistem</h1>
            <p class="login-form-sub">Khusus untuk guru dan administrator sekolah.</p>

            <?php if ($error): ?>
            <div class="alert alert-error" data-auto-close><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;margin-top:8px;">
                    Login
                </button>
            </form>

            <div class="mt-6" style="padding-top:20px;border-top:1px solid var(--stone-light);">
                <p class="text-muted">Ingin membuat laporan tanpa login?</p>
                <a href="murid/index.php" class="btn btn-outline" style="margin-top:10px;">Buat Laporan Anonim</a>
            </div>

            <!-- <div style="margin-top:16px;text-align:center;">
                <p class="text-muted">Belum punya akun?
                    <a href="register.php" style="color:#2563eb;font-weight:600;">Daftar di sini</a>
                </p>
            </div> -->
        </div>
    </div>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>
