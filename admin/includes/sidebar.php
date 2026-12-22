<?php
/** @var string $currentPage */
/** @var array $admin */
$role = $admin['role'] ?? 'viewer';
?>
<aside class="sidebar">
    <a class="brand" href="<?= e(app_url('admin/dashboard.php')) ?>">
        <div class="brand-icon">H</div>
        <div>
            <b>HIMTI UNDIRA</b>
            <small>Admin Panel</small>
        </div>
    </a>
    <nav>
        <div class="nav-caption">MENU UTAMA</div>
        <a class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="<?= e(app_url('admin/dashboard.php')) ?>">
            <i class="fa-solid fa-house"></i><span>Dashboard</span>
        </a>
        <div class="nav-caption">MANAJEMEN KONTEN</div>
        <?php
        $links = [
            'profil' => ['Profil Organisasi', 'fa-building', ['super_admin', 'admin_himti']],
            'kepengurusan' => ['Kepengurusan', 'fa-users', ['super_admin', 'admin_himti']],
            'divisi' => ['Divisi', 'fa-layer-group', ['super_admin', 'admin_himti']],
            'program-kerja' => ['Program Kerja', 'fa-clipboard-list', ['super_admin', 'admin_himti', 'admin_divisi']],
            'kegiatan' => ['Kegiatan', 'fa-calendar-days', ['super_admin', 'admin_himti', 'admin_divisi']],
            'galeri' => ['Galeri', 'fa-images', ['super_admin', 'admin_himti', 'admin_divisi']],
            'aspirasi' => ['Aspirasi', 'fa-comment-dots', ['super_admin', 'admin_himti', 'viewer']],
            'pengguna' => ['Pengguna', 'fa-user-shield', ['super_admin']],
        ];
        foreach ($links as $slug => [$label, $icon, $allowedRoles]):
            if (!in_array($role, $allowedRoles, true))
                continue;
            ?>
            <a class="<?= $currentPage === $slug ? 'active' : '' ?>"
                href="<?= e(app_url('admin/pages/' . $slug . '.php')) ?>">
                <i class="fa-solid <?= $icon ?>"></i><span><?= e($label) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-bottom">
        <b>HIMTI UNDIRA CMS</b>
        <small>Content Management System</small>
        <a href="<?= e(app_url('index.php')) ?>" target="_blank">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Website
        </a>
    </div>
</aside>
<div class="main-area">