<?php
require_once __DIR__ . '/../../config/auth.php';
require_login();

$resources = [
    'profil' => [
        'title' => 'Profil Organisasi',
        'table' => 'organization_profiles',
        'roles' => ['super_admin', 'admin_himti'],
        'fields' => [
            'title' => ['Nama Organisasi', 'text', true],
            'description' => ['Deskripsi Singkat', 'textarea', false],
            'history' => ['Sejarah Organisasi', 'textarea', false],
            'logo_url' => ['Logo Organisasi', 'image_upload', false],
            'status' => ['Tampilkan di Website', 'status', true]
        ]
    ],
    'kepengurusan' => [
        'title' => 'Kepengurusan',
        'table' => 'leaders',
        'roles' => ['super_admin', 'admin_himti'],
        'fields' => [
            'name' => ['Nama Lengkap', 'text', true],
            'position' => ['Jabatan', 'text', true],
            'division_id' => ['Divisi (kosongkan jika bukan anggota divisi)', 'division_select', false],
            'photo_url' => ['Foto', 'image_upload', false],
            'period' => ['Periode Menjabat', 'text', false],
            'sort_order' => ['Urutan Tampil', 'number', false],
            'status' => ['Tampilkan di Website', 'status', true]
        ]
    ],
    'divisi' => [
        'title' => 'Divisi',
        'table' => 'divisions',
        'roles' => ['super_admin', 'admin_himti'],
        'fields' => [
            'name' => ['Nama Divisi', 'text', true],
            'description' => ['Deskripsi Divisi', 'textarea', false],
            'logo_url' => ['Logo Divisi', 'image_upload', false],
            'status' => ['Tampilkan di Website', 'status', true]
        ]
    ],
    'program-kerja' => [
        'title' => 'Program Kerja',
        'table' => 'programs',
        'roles' => ['super_admin', 'admin_himti', 'admin_divisi'],
        'division_field' => 'division_id',
        'fields' => [
            'division_id' => ['Divisi (kosongkan jika program tingkat organisasi)', 'division_select', false],
            'name' => ['Nama Program Kerja', 'text', true],
            'description' => ['Deskripsi Program', 'textarea', false],
            'thumbnail_url' => ['Gambar Program', 'image_upload', false],
            'status' => ['Tampilkan di Website', 'status', true]
        ]
    ],
    'kegiatan' => [
        'title' => 'Kegiatan',
        'table' => 'activities',
        'roles' => ['super_admin', 'admin_himti', 'admin_divisi'],
        'division_field' => 'division_id',
        'fields' => [
            'program_id' => ['Program Terkait (opsional, isi ID program)', 'text', false],
            'division_id' => ['Divisi Penyelenggara (opsional)', 'division_select', false],
            'title' => ['Nama Kegiatan', 'text', true],
            'description' => ['Deskripsi Kegiatan', 'textarea', false],
            'activity_date' => ['Tanggal Kegiatan', 'date', false],
            'location' => ['Lokasi', 'text', false],
            'cover_url' => ['Foto Sampul', 'image_upload', false],
            'status' => ['Tampilkan di Website', 'status', true]
        ]
    ],
    'galeri' => [
        'title' => 'Galeri',
        'table' => 'galleries',
        'roles' => ['super_admin', 'admin_himti', 'admin_divisi'],
        'division_field' => 'division_id',
        'fields' => [
            'activity_id' => ['Kegiatan Terkait (opsional, isi ID kegiatan)', 'text', false],
            'division_id' => ['Divisi Terkait (opsional)', 'division_select', false],
            'image_url' => ['Foto', 'image_upload', true],
            'caption' => ['Keterangan Foto', 'text', false],
            'status' => ['Tampilkan di Website', 'status', true]
        ]
    ],
    'aspirasi' => [
        'title' => 'Aspirasi Masuk',
        'table' => 'aspirations',
        'roles' => ['super_admin', 'admin_himti', 'viewer'],
        'readonly' => true,
        'fields' => [
            'nama' => ['Nama Pengirim', 'text', false],
            'email' => ['Email Pengirim', 'text', false],
            'kategori' => ['Kategori', 'text', true],
            'subjek' => ['Subjek', 'text', true],
            'pesan' => ['Isi Pesan', 'textarea', true],
            'status' => ['Status Tindak Lanjut', 'aspiration_status', true]
        ]
    ],
    'pengguna' => [
        'title' => 'Manajemen Pengguna',
        'table' => 'admin_profiles',
        'roles' => ['super_admin'],
        'fields' => [
            'email' => ['Email Login', 'email', true],
            'password' => ['Password (min. 6 karakter)', 'password', true],
            'full_name' => ['Nama Lengkap', 'text', true],
            'role' => ['Hak Akses', 'role', true],
            'division_id' => ['Divisi (khusus admin divisi, kosongkan jika tidak perlu)', 'division_select', false],
            'is_active' => ['Status Akun', 'boolean', true]
        ]
    ],
];

$key = $resourceKey ?? '';
if (!isset($resources[$key])) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

$cfg = $resources[$key];
$pageTitle = $cfg['title'];
$currentPage = $key;
require_roles($cfg['roles']);
$table = $cfg['table'];
$token = current_token();
$error = '';

$divRes = supabase_request('GET', 'divisions?select=id,name&order=name.asc', null, $token);
$divList = $divRes['ok'] ? ($divRes['data'] ?? []) : [];

function storage_upload(string $bucket, string $path, string $tmpFile, string $mime, string &$errorMsg = '', ?string $token = null): ?string
{
    $url = rtrim(SUPABASE_URL, '/') . '/storage/v1/object/' . $bucket . '/' . ltrim($path, '/');
    $data = file_get_contents($tmpFile);
    if ($data === false) {
        $errorMsg = 'Tidak dapat membaca file yang diupload.';
        return null;
    }
    $bearerToken = $token ?? ($_SESSION['access_token'] ?? SUPABASE_ANON_KEY);
    $headers = [
        'apikey: ' . SUPABASE_ANON_KEY,
        'Authorization: Bearer ' . $bearerToken,
        'Content-Type: ' . $mime,
        'x-upsert: true',
    ];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_TIMEOUT => 30,
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($status < 200 || $status >= 300) {
        $decoded = json_decode((string) $body, true);
        $errorMsg = '[HTTP ' . $status . '] ' . ($decoded['message'] ?? $decoded['error'] ?? (string) $body);
        return null;
    }
    return rtrim(SUPABASE_URL, '/') . '/storage/v1/object/public/' . $bucket . '/' . ltrim($path, '/');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['logout'])) {
    if (!verify_csrf()) {
        $error = 'Token keamanan tidak valid. Muat ulang halaman dan coba lagi.';
    } elseif (!empty($cfg['readonly'])) {
        $error = 'Halaman ini hanya untuk melihat data, tidak bisa diedit dari sini.';
    } elseif (isset($_POST['delete_id']) && $_POST['delete_id'] !== '') {
        $deleteId = (string) $_POST['delete_id'];
        $del = supabase_request('DELETE', $table . '?id=eq.' . rawurlencode($deleteId), null, $token, ['Prefer: return=minimal']);
        flash($del['ok'] ? 'success' : 'error', $del['ok'] ? 'Data berhasil dihapus.' : 'Gagal menghapus data. Periksa RLS dan relasi data.');
        header('Location: ' . app_url('admin/pages/' . $key . '.php'));
        exit;
    } else {
        $payload = [];
        $uploadedUrls = [];

        foreach ($cfg['fields'] as $field => $meta) {
            if ($meta[1] !== 'image_upload')
                continue;
            if (empty($_FILES[$field]['tmp_name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK)
                continue;
            $file = $_FILES[$field];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
            if (!in_array($ext, $allowed, true)) {
                $error = 'Format file tidak didukung. Gunakan JPG, PNG, GIF, WebP, atau SVG.';
                break;
            }
            $mime = $file['type'];
            $filename = $key . '/' . uniqid('', true) . '.' . $ext;
            $storageError = '';
            $url = storage_upload(SUPABASE_STORAGE_BUCKET, $filename, $file['tmp_name'], $mime, $storageError, $token);
            if ($url === null) {
                $error = 'Gagal mengupload gambar ke storage: ' . $storageError;
                break;
            }
            $uploadedUrls[$field] = $url;
        }

        if (empty($error)) {
            foreach ($cfg['fields'] as $field => $meta) {
                if ($field === 'id')
                    continue;
                if ($meta[1] === 'image_upload') {
                    $payload[$field] = $uploadedUrls[$field] ?? ($_POST[$field . '_existing'] ?? null);
                    if ($payload[$field] === '')
                        $payload[$field] = null;
                    continue;
                }
                if (!array_key_exists($field, $_POST))
                    continue;
                $v = $_POST[$field];
                if ($v === '')
                    $v = null;
                if ($field === 'sort_order' && $v !== null)
                    $v = (int) $v;
                if ($field === 'is_active')
                    $v = ($v === 'true' || $v === '1');
                $payload[$field] = $v;
            }
        }

        if (empty($error)) {
            if ($key === 'divisi' && empty($payload['slug'])) {
                $baseSlug = strtolower(trim((string) ($payload['name'] ?? 'divisi')));
                $baseSlug = preg_replace('/[^a-z0-9]+/', '-', $baseSlug);
                $baseSlug = trim((string) $baseSlug, '-');
                $payload['slug'] = $baseSlug . '-' . substr(uniqid(), -4);
            }

            if ($key === 'pengguna') {
                if (empty($_POST['record_id'])) {
                    $email = trim((string) ($payload['email'] ?? ''));
                    $password = (string) ($payload['password'] ?? '');
                    unset($payload['email'], $payload['password']);

                    if ($email === '' || strlen($password) < 6) {
                        $error = 'Email wajib diisi dan password minimal 6 karakter.';
                    } else {
                        $signup = sb_auth_request('signup', [
                            'email' => $email,
                            'password' => $password,
                        ]);

                        $newUserId = $signup['data']['id'] ?? $signup['data']['user']['id'] ?? null;
                        if (!$signup['ok'] || empty($newUserId)) {
                            $error = 'Gagal membuat akun login: ' . ($signup['error'] ?? 'Pastikan email belum terdaftar & password min. 6 karakter.');
                        } else {
                            $payload['id'] = $newUserId;
                            $result = supabase_request('POST', $table, $payload, $token, ['Prefer: return=representation']);
                        }
                    }
                } else {
                    unset($payload['email'], $payload['password']);
                    $result = supabase_request('PATCH', $table . '?id=eq.' . rawurlencode($_POST['record_id']), $payload, $token, ['Prefer: return=representation']);
                }
            } elseif (!empty($cfg['singleton'])) {
                $result = supabase_request('PATCH', $table . '?id=eq.1', $payload, $token, ['Prefer: return=representation']);
            } elseif (!empty($_POST['record_id'])) {
                $result = supabase_request('PATCH', $table . '?id=eq.' . rawurlencode($_POST['record_id']), $payload, $token, ['Prefer: return=representation']);
            } else {
                $result = supabase_request('POST', $table, $payload, $token, ['Prefer: return=representation']);
            }

            if (empty($error)) {
                if (!$result['ok']) {
                    $error = 'Gagal menyimpan data: ' . ($result['error'] ?? 'Terjadi kesalahan. Coba lagi atau hubungi administrator.');
                } else {
                    flash('success', 'Data berhasil disimpan.');
                    header('Location: ' . app_url('admin/pages/' . $key . '.php'));
                    exit;
                }
            }
        }
    }
}

$edit = null;
if (!empty($cfg['singleton'])) {
    $r = supabase_request('GET', $table . '?select=*&limit=1', null, $token);
    $edit = $r['data'][0] ?? null;
} elseif (isset($_GET['edit']) && empty($cfg['readonly'])) {
    $r = supabase_request('GET', $table . '?select=*&id=eq.' . rawurlencode($_GET['edit']) . '&limit=1', null, $token);
    $edit = $r['data'][0] ?? null;
}

$rows = supabase_request('GET', $table . '?select=*&order=created_at.desc.nullslast&limit=100', null, $token);
if (!$rows['ok']) {
    $error = 'Tidak dapat mengambil data. ' . $rows['error'];
}

require __DIR__ . '/header.php';
require __DIR__ . '/sidebar.php';
require __DIR__ . '/navbar.php';
$f = get_flash();
?>
<main class="content">
    <?php if ($f): ?>
        <div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if (empty($cfg['readonly'])): ?>
        <section class="panel">
            <h3><?= $edit ? 'Edit ' . e($cfg['title']) : 'Tambah ' . e($cfg['title']) . ' Baru' ?></h3>
            <p style="font-size:12px;color:#667085;margin:-10px 0 18px">Isi form di bawah lalu klik <b>Simpan</b>. Kolom
                bertanda <b>*</b> wajib diisi.</p>
            <form method="POST" class="data-form" <?php
            $hasImageUpload = !empty(array_filter($cfg['fields'], fn($m) => $m[1] === 'image_upload'));
            if ($hasImageUpload)
                echo 'enctype="multipart/form-data"';
            ?>>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <?php if ($edit): ?>
                    <input type="hidden" name="record_id" value="<?= e($edit['id']) ?>">
                <?php endif; ?>
                <div class="form-grid">
                    <?php foreach ($cfg['fields'] as $field => $meta):
                        if ($field === 'id')
                            continue;
                        if ($key === 'pengguna' && $edit && in_array($field, ['email', 'password'], true))
                            continue;
                        $val = $edit[$field] ?? '';
                        $type = $meta[1];
                        ?>
                        <div class="field <?= in_array($type, ['textarea'], true) ? 'wide' : '' ?>">
                            <label><?= e($meta[0]) ?><?= $meta[2] ? ' *' : '' ?></label>
                            <?php if ($type === 'textarea'): ?>
                                <textarea name="<?= e($field) ?>" <?= $meta[2] ? 'required' : '' ?>><?= e($val) ?></textarea>
                            <?php elseif ($type === 'status'): ?>
                                <select name="<?= e($field) ?>" required>
                                    <option value="draft" <?= $val === 'draft' ? 'selected' : '' ?>>Draft — belum ditampilkan</option>
                                    <option value="published" <?= ($val === 'published' || $val === '') ? 'selected' : '' ?>>Publikasi —
                                        tampil di website</option>
                                    <option value="archived" <?= $val === 'archived' ? 'selected' : '' ?>>Arsip — disembunyikan
                                    </option>
                                </select>
                            <?php elseif ($type === 'division_select'): ?>
                                <select name="<?= e($field) ?>" <?= $meta[2] ? 'required' : '' ?>>
                                    <option value="">— Tidak terikat divisi —</option>
                                    <?php foreach ($divList as $div): ?>
                                        <option value="<?= e($div['id']) ?>" <?= ($val === $div['id']) ? 'selected' : '' ?>><?= e($div['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php elseif ($type === 'role'): ?>
                                <select name="<?= e($field) ?>" required>
                                    <?php foreach (['admin_himti' => 'Admin HIMTI', 'admin_divisi' => 'Admin Divisi', 'viewer' => 'Viewer (hanya lihat)'] as $role => $roleLabel): ?>
                                        <option value="<?= $role ?>" <?= $val === $role ? 'selected' : '' ?>><?= $roleLabel ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php elseif ($type === 'aspiration_status'): ?>
                                <select name="<?= e($field) ?>">
                                    <?php foreach (['baru' => 'Baru — belum dibaca', 'diproses' => 'Sedang Diproses', 'selesai' => 'Selesai Ditindaklanjuti', 'ditolak' => 'Ditolak'] as $s => $sLabel): ?>
                                        <option value="<?= $s ?>" <?= $val === $s ? 'selected' : '' ?>><?= $sLabel ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php elseif ($type === 'boolean'): ?>
                                <select name="<?= e($field) ?>">
                                    <option value="true" <?= ($val === true || $val === 't') ? 'selected' : '' ?>>Aktif — dapat login
                                    </option>
                                    <option value="false" <?= ($val === false || $val === 'f') ? 'selected' : '' ?>>Nonaktif — tidak
                                        dapat login</option>
                                </select>
                            <?php elseif ($type === 'image_upload'): ?>
                                <?php if (!empty($val)): ?>
                                    <div style="margin-bottom:8px">
                                        <img src="<?= e($val) ?>" alt="Preview"
                                            style="max-height:80px;max-width:200px;border-radius:6px;border:1px solid #e9edf3;padding:4px">
                                        <small style="display:block;margin-top:4px;color:#667085">Gambar saat ini — upload file baru
                                            untuk menggantinya.</small>
                                    </div>
                                <?php endif; ?>
                                <input type="hidden" name="<?= e($field) ?>_existing" value="<?= e($val) ?>">
                                <input type="file" name="<?= e($field) ?>" accept="image/*" <?= ($meta[2] && empty($val)) ? 'required' : '' ?>>
                            <?php else: ?>
                                <input type="<?= e($type) ?>" name="<?= e($field) ?>" value="<?= e($val) ?>" <?= $meta[2] ? 'required' : '' ?> <?= $type === 'password' ? 'minlength="6" autocomplete="new-password"' : '' ?>>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="btn primary" type="submit">Simpan</button>
                <?php if ($edit): ?>
                    <a class="btn outline" href="<?= e(app_url('admin/pages/' . $key . '.php')) ?>">Batal</a>
                <?php endif; ?>
            </form>
        </section>
    <?php endif; ?>

    <section class="panel">
        <div class="panel-heading">
            <h3>Daftar <?= e($cfg['title']) ?></h3>
            <span><?= count($rows['data'] ?? []) ?> data tersimpan (maks. 100 ditampilkan)</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Informasi</th>
                        <th>Status / Detail</th>
                        <th>Dibuat</th>
                        <?php if (empty($cfg['readonly'])): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($rows['data'] ?? []) as $row):
                        $primary = $row['name'] ?? $row['title'] ?? $row['full_name'] ?? $row['subjek'] ?? $row['content'] ?? $row['id'];
                        $secondary = $row['position'] ?? $row['kategori'] ?? $row['role'] ?? $row['caption'] ?? $row['email'] ?? '';
                        ?>
                        <tr>
                            <td><b><?= e($primary) ?></b><small><?= e($secondary) ?></small></td>
                            <td><?= e($row['status'] ?? (($row['is_active'] ?? false) ? 'Aktif' : '—')) ?></td>
                            <td><?= e($row['created_at'] ?? '—') ?></td>
                            <?php if (empty($cfg['readonly'])): ?>
                                <td class="actions">
                                    <a href="?edit=<?= e($row['id']) ?>">Edit</a>
                                    <form method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus data ini? Tindakan ini tidak bisa dibatalkan.');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="delete_id" value="<?= e($row['id']) ?>">
                                        <button type="submit" class="danger-link" style="background:none;border:none;padding:0;cursor:pointer;font:inherit;">Hapus</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rows['data'])): ?>
                        <tr>
                            <td colspan="4" class="empty">Belum ada data yang ditambahkan. Gunakan form di atas untuk
                                menambahkan data pertama.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>