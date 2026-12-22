<?php
require_once __DIR__ . '/../../config/auth.php';
require_login();
require_roles(['super_admin']);

$pageTitle = 'Manajemen Pengguna';
$currentPage = 'pengguna';
$admin = current_admin();
$token = current_token();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    if (!verify_csrf()) {
        flash('error', 'Token keamanan tidak valid.');
    } else {
        $uid = trim($_POST['uid'] ?? '');
        $del = sb_admin_auth('DELETE', 'admin/users/' . rawurlencode($uid));
        supabase_request('DELETE', 'admin_profiles?id=eq.' . rawurlencode($uid), null, $token, ['Prefer: return=minimal']);
        flash($del['ok'] ? 'success' : 'error', $del['ok'] ? 'Pengguna berhasil dihapus.' : 'Gagal menghapus: ' . ($del['error'] ?? 'Error tidak diketahui'));
    }
    header('Location: ' . app_url('admin/pages/pengguna.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reset_password') {
    if (!verify_csrf()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $uid = trim($_POST['uid'] ?? '');
        $newpass = trim($_POST['new_password'] ?? '');
        if (strlen($newpass) < 8) {
            $error = 'Password minimal 8 karakter.';
        } else {
            $res = sb_admin_auth('PUT', 'admin/users/' . rawurlencode($uid), ['password' => $newpass]);
            if ($res['ok']) {
                flash('success', 'Password berhasil diperbarui.');
                header('Location: ' . app_url('admin/pages/pengguna.php'));
                exit;
            } else {
                $error = 'Gagal reset password: ' . ($res['error'] ?? 'Error tidak diketahui');
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_user') {
    if (!verify_csrf()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $full_name = trim($_POST['full_name'] ?? '');
        $role = trim($_POST['role'] ?? 'viewer');
        $div_id = trim($_POST['division_id'] ?? '') ?: null;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } elseif (strlen($password) < 8) {
            $error = 'Password minimal 8 karakter.';
        } elseif (empty($full_name)) {
            $error = 'Nama lengkap wajib diisi.';
        } else {
            $authRes = sb_admin_auth('POST', 'admin/users', [
                'email' => $email,
                'password' => $password,
                'email_confirm' => true,
            ]);

            if (!$authRes['ok'] || empty($authRes['data']['id'])) {
                $error = 'Gagal membuat akun: ' . ($authRes['error'] ?? 'Periksa apakah email sudah terdaftar.');
            } else {
                $uid = $authRes['data']['id'];

                $profileRes = supabase_request('POST', 'admin_profiles', [
                    'id' => $uid,
                    'full_name' => $full_name,
                    'role' => $role,
                    'division_id' => $div_id,
                    'is_active' => true,
                ], $token, ['Prefer: return=minimal']);

                if (!$profileRes['ok']) {
                    sb_admin_auth('DELETE', 'admin/users/' . $uid);
                    $error = 'Akun berhasil dibuat tapi gagal menyimpan profil: ' . ($profileRes['error'] ?? '') . '. Akun telah dibatalkan.';
                } else {
                    flash('success', 'Pengguna ' . $full_name . ' berhasil ditambahkan.');
                    header('Location: ' . app_url('admin/pages/pengguna.php'));
                    exit;
                }
            }
        }
    }
}

$users = supabase_request('GET', 'admin_profiles?select=*&order=created_at.desc', null, $token);
$userList = $users['ok'] ? ($users['data'] ?? []) : [];

$divRes = supabase_request('GET', 'divisions?select=id,name&status=eq.published&order=name.asc', null, $token);
$divList = $divRes['ok'] ? ($divRes['data'] ?? []) : [];

$f = get_flash();
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/sidebar.php';
require __DIR__ . '/../includes/navbar.php';
?>
<main class="content">
    <?php if ($f): ?>
        <div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <section class="panel">
        <h3>Tambah Pengguna Baru</h3>
        <p style="font-size:12px;color:#667085;margin:-10px 0 18px">Pengguna baru akan langsung aktif dan bisa login ke
            panel admin. Kolom bertanda <b>*</b> wajib diisi.</p>
        <form method="POST" class="data-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create_user">
            <div class="form-grid">
                <div class="field">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="full_name" required placeholder="contoh: Budi Santoso">
                </div>
                <div class="field">
                    <label>Email *</label>
                    <input type="email" name="email" required placeholder="contoh: budi@email.com">
                </div>
                <div class="field">
                    <label>Password * <small style="font-weight:400;color:#9aa4b2">(min. 8 karakter)</small></label>
                    <input type="password" name="password" required minlength="8" placeholder="Buat password yang kuat">
                </div>
                <div class="field">
                    <label>Hak Akses *</label>
                    <select name="role" required>
                        <option value="admin_himti">Admin HIMTI — kelola semua konten</option>
                        <option value="admin_divisi">Admin Divisi — kelola konten divisi tertentu</option>
                        <option value="viewer" selected>Viewer — hanya bisa melihat data</option>
                    </select>
                </div>
                <div class="field">
                    <label>Divisi <small style="font-weight:400;color:#9aa4b2">(isi jika Admin Divisi)</small></label>
                    <select name="division_id">
                        <option value="">— Tidak terikat divisi —</option>
                        <?php foreach ($divList as $div): ?>
                            <option value="<?= e($div['id']) ?>"><?= e($div['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button class="btn primary" type="submit">Simpan Pengguna</button>
        </form>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <h3>Daftar Pengguna Admin</h3>
            <span><?= count($userList) ?> pengguna terdaftar</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Hak Akses</th>
                        <th>Divisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($userList as $u): ?>
                        <tr>
                            <td>
                                <b><?= e($u['full_name']) ?></b>
                                <small><?= e($u['id']) ?></small>
                            </td>
                            <td><?= e(match ($u['role'] ?? '') {
                                'super_admin' => 'Super Admin',
                                'admin_himti' => 'Admin HIMTI',
                                'admin_divisi' => 'Admin Divisi',
                                'viewer' => 'Viewer',
                                default => $u['role'] ?? '—'
                            }) ?></td>
                            <td><?= e($u['division_id'] ?? '—') ?></td>
                            <td><?= ($u['is_active'] ?? false) ? '<span style="color:#067647">● Aktif</span>' : '<span style="color:#b42318">● Nonaktif</span>' ?>
                            </td>
                            <td class="actions">
                                <?php if (($u['role'] ?? '') !== 'super_admin'): ?>
                                    <button class="btn outline small"
                                        onclick="openResetModal('<?= e($u['id']) ?>', '<?= e(addslashes($u['full_name'])) ?>')">
                                        Reset Password</button>
                                    <form method="POST" style="display:inline"
                                        onsubmit="return confirm('Yakin ingin menghapus akun <?= e(addslashes($u['full_name'])) ?>? Tindakan ini tidak bisa dibatalkan.');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="uid" value="<?= e($u['id']) ?>">
                                        <button type="submit" class="danger-link"
                                            style="background:none;border:none;padding:0;cursor:pointer;font:inherit;">Hapus</button>
                                    </form>
                                <?php else: ?>
                                    <span style="font-size:11px;color:#9aa4b2">— tidak bisa dihapus —</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($userList)): ?>
                        <tr>
                            <td colspan="5" class="empty">Belum ada pengguna yang terdaftar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<div id="reset-modal"
    style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
    <div
        style="background:#fff;border-radius:14px;padding:32px;width:min(420px,90%);box-shadow:0 20px 60px rgba(0,0,0,.2)">
        <h3 style="margin:0 0 6px;font-size:16px">Reset Password</h3>
        <p id="reset-modal-name" style="font-size:12px;color:#667085;margin:0 0 20px"></p>
        <form method="POST" class="data-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="reset_password">
            <input type="hidden" name="uid" id="reset-uid">
            <div class="field" style="margin-bottom:16px">
                <label>Password Baru * <small style="font-weight:400;color:#9aa4b2">(min. 8 karakter)</small></label>
                <input type="password" name="new_password" required minlength="8" placeholder="Masukkan password baru">
            </div>
            <div style="display:flex;gap:10px">
                <button class="btn primary" type="submit">Simpan Password</button>
                <button class="btn outline" type="button" onclick="closeResetModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openResetModal(uid, name) {
        document.getElementById('reset-uid').value = uid;
        document.getElementById('reset-modal-name').textContent = 'Pengguna: ' + name;
        const m = document.getElementById('reset-modal');
        m.style.display = 'flex';
    }
    function closeResetModal() {
        document.getElementById('reset-modal').style.display = 'none';
    }
    document.getElementById('reset-modal').addEventListener('click', function (e) {
        if (e.target === this) closeResetModal();
    });
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>