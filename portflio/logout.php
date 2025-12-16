<?php
require_once __DIR__ . '/includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        logout_user();
        set_flash('success', 'Çıkış yapıldı.');
    }
}
header('Location: index.php');
exit;
