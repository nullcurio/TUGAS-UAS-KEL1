<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth_helper.php';

if (isLoggedIn()) {
    writeAuditLog($pdo, 'LOGOUT', null, 'Pengguna keluar dari sistem.');
}
$_SESSION = [];
session_destroy();
session_start();
setFlash('success', 'Anda telah berhasil keluar dari sistem.');
header('Location: login.php');
exit;