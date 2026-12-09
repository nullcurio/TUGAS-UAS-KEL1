<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_helper.php';

requireStaffRole();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../dashboard.php');
    exit;
}

$itemId = (int)($_POST['item_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM items WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $itemId]);
$item = $stmt->fetch();

if (!$item) {
    setFlash('error', 'Data laporan tidak ditemukan.');
    header('Location: ../dashboard.php');
    exit;
}

// Hapus file foto lokal jika bukan gambar default/eksternal
if (str_starts_with($item['photo_path'], 'assets/uploads/')) {
    $fullPath = dirname(__DIR__) . '/' . $item['photo_path'];
    if (is_file($fullPath)) {
        @unlink($fullPath);
    }
}

$pdo->prepare("DELETE FROM items WHERE id = :id")->execute([':id' => $itemId]);
writeAuditLog($pdo, 'DELETE_REPORT', $item['report_code'], "Menghapus data laporan '{$item['item_name']}' dari sistem.");

setFlash('success', "Laporan {$item['report_code']} ({$item['item_name']}) berhasil dihapus.");
header('Location: ../dashboard.php');
exit;