<?php
require_once __DIR__ . '/../config/auth.php';
if (current_admin() && refresh_admin_session()) {
    header('Location: ' . app_url('admin/dashboard.php')); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $error = 'Sesi formulir tidak valid. Muat ulang halaman.';
    else {
        $email = trim($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $auth = sb_auth_request('token?grant_type=password', ['email'=>$email, 'password'=>$password]);
        if (!$auth['ok'] || empty($auth['data']['access_token'])) {
            $error = 'Email atau password tidak valid.';
        } else {
            $token = $auth['data']['access_token'];
            $uid = $auth['data']['user']['id'] ?? '';
            $profile = supabase_request('GET', 'admin_profiles?select=id,full_name,role,division_id,is_active&id=eq.' . rawurlencode($uid) . '&limit=1', null, $token);
            $p = $profile['data'][0] ?? null;
            if (!$profile['ok'] || !$p || empty($p['is_active'])) {
                sb_auth_request('logout', [], $token);
                $error = 'Akun belum terdaftar sebagai administrator aktif. Hubungi Super Admin.';
            } else {
                session_regenerate_id(true);
                $_SESSION['admin'] = $p;
                $_SESSION['access_token'] = $token;
                $_SESSION['refresh_token'] = $auth['data']['refresh_token'];
                $_SESSION['expires_at'] = time() + (int)($auth['data']['expires_in'] ?? 3600);
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                header('Location: ' . app_url('admin/dashboard.php')); exit;
            }
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Admin | HIMTI UNDIRA</title><link rel="stylesheet" href="../assets/css/admin.css"></head>
<body class="login-body"><div class="login-card">
<div class="login-mark">H</div><p class="eyebrow">CONTENT MANAGEMENT SYSTEM</p><h1>HIMTI UNDIRA</h1><p class="muted">Masuk ke panel administrasi</p>
<?php if ($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="POST">
<input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Email</label><input type="email" name="email" required autocomplete="username" placeholder="admin@email.com">
<label>Password</label><input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
<button class="btn primary full" type="submit">Masuk ke Dashboard</button>
</form><p class="login-note">Akses hanya untuk akun administrator yang terdaftar.</p>
</div></body></html>
