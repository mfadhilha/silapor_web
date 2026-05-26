<?php
require_once __DIR__ . '/../config/db.php';
requireLogin('admin');
 
$success = '';
$error   = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'tambah') {
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $email    = trim($_POST['email'] ?? '');
    $id_role  = (int)($_POST['id_role'] ?? 0);
 
    if (!$nama || !$username || !$password || !$id_role) {
        $error = 'Mohon lengkapi semua kolom yang wajib diisi.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (id_role, nama, username, password, email) VALUES (?,?,?,?,?)");
        $stmt->bind_param('issss', $id_role, $nama, $username, $hash, $email);
        try {
            $stmt->execute();
            $success = 'Pengguna berhasil ditambahkan.';
        } catch (mysqli_sql_exception $e) {
            $error = 'Error: ' . $e->getMessage() . ' (code: ' . $e->getCode() . ')';
        }
    }
}
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    $id       = (int)($_POST['id_user'] ?? 0);
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $id_role  = (int)($_POST['id_role'] ?? 0);
    $password = $_POST['password'] ?? '';
 
    if (!$nama || !$username || !$id_role) {
        $error = 'Mohon lengkapi semua kolom yang wajib diisi.';
    } else {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET nama=?, username=?, email=?, id_role=?, password=? WHERE id_user=?");
            $stmt->bind_param('sssssi', $nama, $username, $email, $id_role, $hash, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET nama=?, username=?, email=?, id_role=? WHERE id_user=?");
            $stmt->bind_param('sssii', $nama, $username, $email, $id_role, $id);
        }
        if ($stmt->execute()) {
            $success = 'Data pengguna berhasil diperbarui.';
        } else {
            $error = 'Username sudah digunakan oleh pengguna lain.';
        }
    }
}
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'hapus') {
    $id = (int)($_POST['id_user'] ?? 0);
    if ($id === (int)$_SESSION['id_user']) {
        $error = 'Tidak dapat menghapus akun yang sedang digunakan.';
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id_user = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $success = 'Pengguna berhasil dihapus.';
        } else {
            $error = 'Gagal menghapus pengguna.';
        }
    }
}
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    $id = (int)($_POST['id_user'] ?? 0);
    $stmt = $conn->prepare("UPDATE users SET is_active = 1 - is_active WHERE id_user = ? AND id_user != ?");
    $stmt->bind_param('ii', $id, $_SESSION['id_user']);
    $stmt->execute();
    $success = 'Status pengguna diperbarui.';
}
 
$users = $conn->query("
    SELECT u.*, r.nama_role FROM users u
    JOIN roles r ON u.id_role = r.id_role
    ORDER BY r.nama_role, u.nama
")->fetch_all(MYSQLI_ASSOC);
 
$roles = $conn->query("SELECT * FROM roles ORDER BY id_role")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Pengguna - Admin SILAPOR</title>

<link rel="stylesheet" href="../assets/css/base.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<?php include '../partials/navbar.php'; ?>
 
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="sidebar-label">Admin Panel</div>
            <a href="/silapor_web/admin/index.php" class="sidebar-item">
                Dashboard
            </a>
            <a href="/silapor_web/admin/laporan.php" class="sidebar-item">
                Semua Laporan
            </a>
            <a href="/silapor_web/admin/users.php" class="sidebar-item active">
                Manajemen User
            </a>
            <a href="/silapor_web/admin/kategori.php" class="sidebar-item">
                Kategori
            </a>
        </div>
        <div class="sidebar-divider"></div>
        <div class="sidebar-section">
            <a href="/silapor_web/logout.php" class="sidebar-item" style="color:var(--red);">
                Logout
            </a>
        </div>
    </aside>
 
    <main class="main-content">
        <?php if ($success): ?><div class="alert alert-success" data-auto-close><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error" data-auto-close><?= htmlspecialchars($error) ?></div><?php endif; ?>
 
        <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">
 
            <div>
                <div class="section-heading">
                    <h2>Pengguna Sistem</h2>
                </div>
                <div class="card">
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td style="font-weight:500;"><?= htmlspecialchars($u['nama']) ?></td>
                                    <td style="font-size:0.85rem;color:var(--stone);"><?= htmlspecialchars($u['username']) ?></td>
                                    <td>
                                        <span class="badge" style="background:var(--cream-dark);color:var(--ink-soft);">
                                            <?= htmlspecialchars($u['nama_role']) ?>
                                        </span>
                                    </td>
                                    <td style="font-size:0.85rem;"><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                    <td>
                                        <?php if ($u['is_active']): ?>
                                        <span class="badge badge-selesai">Aktif</span>
                                        <?php else: ?>
                                        <span class="badge badge-ditolak">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-group" style="justify-content:center;">
                                            <button type="button" class="btn btn-ghost btn-sm"
                                                onclick="openEditModal(<?= htmlspecialchars(json_encode($u)) ?>)">
                                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                Edit
                                            </button>
 
                                            <?php if ($u['id_user'] != $_SESSION['id_user']): ?>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="action" value="toggle">
                                                <input type="hidden" name="id_user" value="<?= $u['id_user'] ?>">
                                                <button type="submit" class="btn btn-ghost btn-sm">
                                                    <?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                                </button>
                                            </form>
 
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="openDeleteModal(<?= $u['id_user'] ?>, '<?= htmlspecialchars($u['nama'], ENT_QUOTES) ?>')">
                                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                Hapus
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
 
            <div>
                <div class="section-heading"><h2>Tambah Pengguna</h2></div>
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="tambah">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap <span class="text-red">*</span></label>
                                <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Role <span class="text-red">*</span></label>
                                <select name="id_role" class="form-control" required>
                                    <option value="">-- Pilih role --</option>
                                    <?php foreach ($roles as $r): ?>
                                    <option value="<?= $r['id_role'] ?>"><?= ucfirst(htmlspecialchars($r['nama_role'])) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Username <span class="text-red">*</span></label>
                                <input type="text" name="username" class="form-control" placeholder="Username unik" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Password <span class="text-red">*</span></label>
                                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required minlength="6">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="email@sekolah.id">
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Tambah Pengguna</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
 
<div class="modal-overlay" id="modalEdit">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Pengguna</h3>
            <button class="modal-close" onclick="closeModal('modalEdit')">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id_user" id="edit_id_user">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="text-red">*</span></label>
                    <input type="text" name="nama" id="edit_nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Role <span class="text-red">*</span></label>
                    <select name="id_role" id="edit_id_role" class="form-control" required>
                        <?php foreach ($roles as $r): ?>
                        <option value="<?= $r['id_role'] ?>"><?= ucfirst(htmlspecialchars($r['nama_role'])) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Username <span class="text-red">*</span></label>
                    <input type="text" name="username" id="edit_username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="edit_email" class="form-control">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin diganti" minlength="6">
                    <p class="password-hint">Biarkan kosong jika tidak ingin mengubah password.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modalEdit')">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
 
<div class="modal-overlay" id="modalHapus">
    <div class="modal">
        <form method="POST" action="">
            <input type="hidden" name="action" value="hapus">
            <input type="hidden" name="id_user" id="hapus_id_user">
            <div class="modal-body" style="padding-top:32px;">
                <div class="confirm-icon">
                    <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <div class="confirm-text">
                    <h3>Hapus Pengguna?</h3>
                    <p>Akun <strong id="hapus_nama"></strong> akan dihapus permanen dan tidak dapat dikembalikan.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modalHapus')">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm" style="background:var(--red);">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
 
<script src="/silapor_web/assets/js/main.js"></script>
<script>
function openEditModal(user) {
    document.getElementById('edit_id_user').value  = user.id_user;
    document.getElementById('edit_nama').value     = user.nama;
    document.getElementById('edit_username').value = user.username;
    document.getElementById('edit_email').value    = user.email ?? '';
    document.getElementById('edit_id_role').value  = user.id_role;
    document.getElementById('modalEdit').classList.add('active');
}
 
function openDeleteModal(id, nama) {
    document.getElementById('hapus_id_user').value = id;
    document.getElementById('hapus_nama').textContent = nama;
    document.getElementById('modalHapus').classList.add('active');
}
 
function closeModal(id) {
    document.getElementById(id).classList.remove('active');
}
 
document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
        if (e.target === this) closeModal(this.id);
    });
});
 
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.active').forEach(m => m.classList.remove('active'));
    }
});
</script>
</body>
</html>
 