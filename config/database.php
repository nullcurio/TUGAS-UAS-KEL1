<?php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'pnc_lost_and_found');
define('DB_USER', 'root');
define('DB_PASS', ''); // Laragon & XAMPP default kosong
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:20px;border:2px solid #dc2626;background:#fef2f2;color:#991b1b;border-radius:10px;">
        <h3>Koneksi Database Gagal</h3>
        <p>Pastikan MySQL Laragon/XAMPP menyala dan <code>database.sql</code> sudah diimpor.</p>
        <small>' . htmlspecialchars($e->getMessage()) . '</small>
    </div>');
}