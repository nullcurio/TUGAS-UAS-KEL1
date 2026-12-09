<?php
require_once __DIR__ . '/auth_helper.php';
$user = currentUser();
$roleClass = $user ? 'role-' . $user['role'] : 'role-mahasiswa';
$roleLabel = $user ? ucfirst($user['role']) : 'Tamu';
$displayName = $user ? $user['full_name'] : 'Pengunjung';
$currentPage = basename($_SERVER['PHP_SELF']);
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'PNC Lost & Found Campus') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= e($roleClass) ?>">
    <input type="checkbox" id="sidebar-toggle" class="sidebar-toggle-input">
    <label for="sidebar-toggle" class="sidebar-backdrop" aria-label="Tutup Menu"></label>

    <div class="app-layout">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-logo-container">
                    <img src="Logo-PNC-3.png" alt="Logo PNC" class="sidebar-logo">
                    <div class="brand-text">
                        <span class="brand-title">PNC Lost &amp; Found</span>
                        <span class="brand-tag">PORTAL KAMPUS</span>
                    </div>
                </div>
                <label for="sidebar-toggle" class="sidebar-close-btn" aria-label="Tutup Menu">&times;</label>
            </div>

            <nav class="sidebar-nav">
                <span class="nav-category">MENU UTAMA</span>
                <a href="index.php" class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">
                    <span class="nav-text">🏠 Beranda</span>
                </a>
                <a href="lapor.php" class="nav-link <?= $currentPage === 'lapor.php' ? 'active' : '' ?>">
                    <span class="nav-text">📝 Laporkan Barang</span>
                </a>
                <a href="dashboard.php" class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                    <span class="nav-text">📊 Riwayat &amp; Verifikasi</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <?php if ($user): ?>
                    <a href="logout.php" class="nav-link logout-btn">
                        <span class="nav-text">🚪 Keluar (Logout)</span>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="nav-link">
                        <span class="nav-text">🔐 Login Petugas / Mhs</span>
                    </a>
                <?php endif; ?>
            </div>
        </aside>

        <div class="main-wrapper">
            <header class="topbar">
                <div class="topbar-left">
                    <label for="sidebar-toggle" class="sidebar-toggle-btn" aria-label="Toggle Sidebar Menu">
                        <span class="hamburger-bar"></span>
                        <span class="hamburger-bar"></span>
                        <span class="hamburger-bar"></span>
                    </label>
                    <div class="topbar-title">
                        <h1><?= e($headerTitle ?? 'PNC Lost & Found Portal Campus') ?></h1>
                        <p><?= e($headerSubtitle ?? 'Pusat Informasi & Pelaporan Barang Hilang atau Ditemukan') ?></p>
                    </div>
                </div>

                <div class="user-profile-badge">
                    <span class="user-role-pill"><?= e($roleLabel) ?></span>
                    <span class="user-display-name"><?= e($displayName) ?></span>
                </div>
            </header>

            <main>
                <?php if ($flash): ?>
                    <div class="flash-alert flash-<?= e($flash['type']) ?>" role="alert">
                        <span><?= e($flash['message']) ?></span>
                    </div>
                <?php endif; ?>