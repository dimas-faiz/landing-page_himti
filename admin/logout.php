<?php
require_once __DIR__ . '/../config/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    http_response_code(400); exit('Permintaan tidak valid.');
}
if (current_token()) sb_auth_request('logout', [], current_token());
clear_admin_session();
header('Location: ' . app_url('admin/login.php'));
exit;
