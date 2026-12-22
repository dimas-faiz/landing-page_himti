<?php
require_once __DIR__ . '/config/supabase.php';

function h($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function public_get($table, $query = 'select=*')
{
    $r = supabase_request('GET', $table . '?' . $query);
    return $r['ok'] && is_array($r['data']) ? $r['data'] : [];
}

$settings = public_get('site_settings', 'select=*&limit=1')[0] ?? [];
$profile = public_get('organization_profiles', 'select=*&status=eq.published&limit=1')[0] ?? [];
$visions = public_get('vision_missions', 'select=*&status=eq.published&order=sort_order.asc');
$leaders = public_get('leaders', 'select=*&status=eq.published&order=sort_order.asc');
$divisions = public_get('divisions', 'select=*&status=eq.published&order=created_at.asc');
$programs = public_get('programs', 'select=*&status=eq.published&order=created_at.desc&limit=6');
$galleries = public_get('galleries', 'select=*&status=eq.published&order=created_at.desc&limit=9');
$name = $settings['site_name'] ?? 'HIMTI UNDIRA';
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= h($name) ?></title>
    <meta name="description"
        content="<?= h($settings['tagline'] ?? 'Himpunan Mahasiswa Teknik Informatika Universitas Dian Nusantara') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/site.css">
</head>

<body>
    <header class="site-header">
        <a class="site-brand" href="#home">
            <?php if (!empty($profile['logo_url'])): ?>
                <img src="<?= h($profile['logo_url']) ?>" alt="Logo HIMTI">
            <?php endif; ?>
            <div>
                <span class="brand-name"><?= h($name) ?></span>
                <span class="brand-sub">Universitas Dian Nusantara</span>
            </div>
        </a>
        <nav class="nav-menu" id="navMenu">
            <a class="nav-link" href="#home">Home</a>
            <a class="nav-link" href="#about">About Us</a>
            <a class="nav-link" href="#program">Program</a>
            <a class="nav-link" href="#pengurus">Pengurus</a>
            <a class="nav-link" href="#divisi">Divisi</a>
            <a class="nav-link" href="#galeri">Galeri</a>
            <a class="nav-link" href="#aspirasi">Aspirasi</a>
        </nav>
        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu navigasi" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>
    </header>

    <main>
        <?php require __DIR__ . '/includes/sections/hero.php'; ?>
        <?php require __DIR__ . '/includes/sections/stats.php'; ?>
        <?php require __DIR__ . '/includes/sections/about.php'; ?>
        <?php require __DIR__ . '/includes/sections/program.php'; ?>
        <?php require __DIR__ . '/includes/sections/pengurus.php'; ?>
        <?php require __DIR__ . '/includes/sections/divisi.php'; ?>
        <?php require __DIR__ . '/includes/sections/galeri.php'; ?>
        <?php require __DIR__ . '/includes/sections/aspirasi.php'; ?>
    </main>

    <footer>
        <div>
            <b><?= h($name) ?></b>
            <p><?= h($settings['address'] ?? 'Universitas Dian Nusantara') ?></p>
            <p><?= h($settings['email'] ?? '') ?> <?= h($settings['phone'] ?? '') ?></p>
        </div>
        <div class="social">
            <?php if (!empty($settings['instagram_url'])): ?>
                <a href="<?= h($settings['instagram_url']) ?>" target="_blank" rel="noopener">Instagram</a>
            <?php endif; ?>
            <?php if (!empty($settings['youtube_url'])): ?>
                <a href="<?= h($settings['youtube_url']) ?>" target="_blank" rel="noopener">YouTube</a>
            <?php endif; ?>
        </div>
        <small>© <?= date('Y') ?> HIMTI UNDIRA. All rights reserved.</small>
    </footer>

    <script>
        window.HIMTI_CONFIG = {
            supabaseUrl: <?= json_encode(SUPABASE_URL) ?>,
            supabaseKey: <?= json_encode(SUPABASE_ANON_KEY) ?>
        };
    </script>
    <script src="assets/js/site.js"></script>
</body>

</html>