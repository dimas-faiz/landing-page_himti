<?php
require_once __DIR__ . '/../config/auth.php';
if (current_admin() && refresh_admin_session()) {
    header('Location: ' . app_url('admin/dashboard.php'));
} else {
    header('Location: ' . app_url('admin/login.php'));
}
exit;
