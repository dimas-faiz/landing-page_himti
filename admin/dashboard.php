<?php
require_once __DIR__ . '/../config/auth.php';
require_login();

$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
$role = $admin['role'] ?? 'viewer';
$token = current_token();

$divisionName = 'Seluruh organisasi / tidak dibatasi divisi';
if (!empty($admin['division_id'])) {
    $divRes = supabase_request(
        'GET',
        'divisions?select=name&id=eq.' . rawurlencode($admin['division_id']) . '&limit=1',
        null,
        $token
    );
    $divisionName = $divRes['data'][0]['name'] ?? '—';
}

$allTables = [
    'organization_profiles' => ['Profil', ['super_admin', 'admin_himti']],
    'leaders' => ['Pengurus', ['super_admin', 'admin_himti']],
    'divisions' => ['Divisi', ['super_admin', 'admin_himti']],
    'programs' => ['Program Kerja', ['super_admin', 'admin_himti', 'admin_divisi']],
    'activities' => ['Kegiatan', ['super_admin', 'admin_himti', 'admin_divisi']],
    'galleries' => ['Galeri', ['super_admin', 'admin_himti', 'admin_divisi']],
    'aspirations' => ['Aspirasi', ['super_admin', 'admin_himti', 'viewer']],
];

$tables = [];
foreach ($allTables as $table => [$label, $allowedRoles]) {
    if (in_array($role, $allowedRoles, true)) {
        $tables[$table] = $label;
    }
}

$counts = [];
foreach ($tables as $table => $label) {
    $r = supabase_request('GET', $table . '?select=id', null, $token, ['Prefer: count=exact', 'Range: 0-0']);
    $counts[$table] = ($r['ok'] && isset($r['data'][0])) ? 'Tersedia' : '—';
}

$welcomeDesc = match ($role) {
    'super_admin' => 'Kelola seluruh konten website, data organisasi, dan manajemen pengguna admin HIMTI UNDIRA.',
    'admin_himti' => 'Kelola informasi organisasi, kepengurusan, divisi, program kerja, kegiatan, galeri, dan aspirasi.',
    'admin_divisi' => 'Kelola program kerja, kegiatan, dan galeri untuk divisi ' . $divisionName . '.',
    default => 'Lihat ringkasan data publikasi dan daftar aspirasi masuk HIMTI UNDIRA.',
};

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/sidebar.php';
require __DIR__ . '/includes/navbar.php';
$f = get_flash();
?>
<main class="content">
    <?php if ($f): ?>
        <div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endif; ?>
    <section class="welcome">
        <span class="eyebrow">RINGKASAN SISTEM</span>
        <h2>Selamat datang, <?= e($admin['full_name']) ?>.</h2>
        <p><?= e($welcomeDesc) ?></p>
    </section>
    <div class="stat-grid">
        <?php foreach ($tables as $table => $label): ?>
            <article class="stat-card">
                <small><?= e($label) ?></small>
                <strong><?= e($counts[$table]) ?></strong>
                <span>Data pada database</span>
            </article>
        <?php endforeach; ?>
    </div>
    <section class="panel">
        <h3>Informasi akun</h3>
        <div class="detail-grid">
            <div>
                <small>Nama</small>
                <b><?= e($admin['full_name']) ?></b>
            </div>
            <div>
                <small>Role</small>
                <b><?= e(ucwords(str_replace('_', ' ', $role))) ?></b>
            </div>
            <div>
                <small>Status</small>
                <b>Aktif</b>
            </div>
            <div>
                <small>Akses divisi</small>
                <b><?= e($divisionName) ?></b>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>