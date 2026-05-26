<?php
require_once __DIR__ . '/config/db.php';

if (isLoggedIn()) {
    header('Location: /silapor_web/index.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if (!$nama || !$username || !$password || !$konfirmasi) {
        $error = 'Mohon lengkapi semua kolom yang wajib diisi.';
    } elseif (strlen($username) < 4) {
        $error = 'Username minimal 4 karakter.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username hanya boleh berisi huruf, angka, dan underscore.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $cek = $conn->prepare("SELECT id_user FROM users WHERE username = ?");
        $cek->bind_param('s', $username);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error = 'Username sudah digunakan. Coba username lain.';
        } else {
            $role_row = $conn->query("SELECT id_role FROM roles WHERE nama_role = 'murid' LIMIT 1")->fetch_assoc();
            if (!$role_row) {
                $error = 'Konfigurasi role tidak ditemukan. Hubungi administrator.';
            } else {
                $id_role = $role_row['id_role'];
                $hash    = password_hash($password, PASSWORD_BCRYPT);

                $stmt = $conn->prepare("INSERT INTO users (id_role, nama, username, password, email) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param('issss', $id_role, $nama, $username, $hash, $email);

                if ($stmt->execute()) {
                    $success = 'Akun berhasil dibuat! Silakan login dengan username dan password kamu.';
                } else {
                    $error = 'Terjadi kesalahan. Silakan coba lagi.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun - SILAPOR</title>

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
        <h2 class="login-tagline">Buat Akun<br><span>Siswamu.</span></h2>
        <p class="login-sub">Daftarkan diri kamu untuk dapat mengakses fitur pelaporan, memantau status laporan, dan berkontribusi pada lingkungan sekolah yang lebih baik.</p>
    </div>

    <div class="login-right">
        <div style="max-width:380px;width:100%">

            <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <div style="text-align:center;margin-top:24px;">
                <a href="login.php" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">Pergi ke Halaman Login</a>
            </div>

            <?php else: ?>

            <h1 class="login-form-title">Daftar Akun Siswa</h1>
            <p class="login-form-sub">Isi data di bawah untuk membuat akun baru.</p>

            <?php if ($error): ?>
            <div class="alert alert-error" data-auto-close><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap <span class="text-red">*</span></label>
                    <input type="text" id="nama" name="nama" class="form-control"
                           placeholder="Masukkan nama lengkap kamu"
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required maxlength="100">
                </div>

                <div class="form-group">
                    <label class="form-label" for="username">Username <span class="text-red">*</span></label>
                    <input type="text" id="username" name="username" class="form-control"
                           placeholder="Huruf, angka, dan underscore (min. 4 karakter)"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required maxlength="50">
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email <span style="color:var(--gray-mid);font-weight:400;">(opsional)</span></label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="email@sekolah.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" maxlength="100">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password <span class="text-red">*</span></label>
                    <div style="position:relative;">
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Minimal 6 karakter" required maxlength="100"
                               style="padding-right:40px;">
                        <button type="button" onclick="togglePassword('password', this)"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray-mid);padding:0;line-height:1;">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="konfirmasi_password">Konfirmasi Password <span class="text-red">*</span></label>
                    <div style="position:relative;">
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control"
                               placeholder="Ulangi password kamu" required maxlength="100"
                               style="padding-right:40px;">
                        <button type="button" onclick="togglePassword('konfirmasi_password', this)"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray-mid);padding:0;line-height:1;">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;margin-top:8px;">
                    Buat Akun
                </button>
            </form>

            <div class="mt-6" style="padding-top:20px;border-top:1px solid var(--gray);text-align:center;">
                <p class="text-muted">Sudah punya akun?
                    <a href="login.php" style="color:#2563eb;font-weight:600;">Login di sini</a>
                </p>
            </div>

            <?php endif; ?>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
<script>
function togglePassword(fieldId, btn) {
    const input = document.getElementById(fieldId);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.style.color = isText ? 'var(--gray-mid)' : 'var(--red)';
}
</script>
</body>
</html>
