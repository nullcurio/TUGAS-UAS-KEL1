<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/upload_helper.php';

requireStaffRole();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../dashboard.php');
    exit;
}

$itemId        = (int)($_POST['item_id'] ?? 0);
$namaPenerima  = trim($_POST['nama_penerima'] ?? '');
$tglDiambil    = trim($_POST['tgl_diambil'] ?? '');
$namaPetugas   = trim($_POST['nama_petugas_satpam'] ?? '');
$catatan       = trim($_POST['catatan_verifikasi'] ?? '');

if ($itemId <= 0 || $namaPenerima === '' || $tglDiambil === '' || $namaPetugas === '') {
    setFlash('error', 'Semua kolom verifikasi wajib diisi.');
    header('Location: ../dashboard.php#sop-modal');
    exit;
}

$stmtItem = $pdo->prepare("SELECT * FROM items WHERE id = :id AND status = 'diamankan' LIMIT 1");
$stmtItem->execute([':id' => $itemId]);
$item = $stmtItem->fetch();

if (!$item) {
    setFlash('error', 'Barang tidak ditemukan atau sudah pernah diverifikasi sebelumnya.');
    header('Location: ../dashboard.php');
    exit;
}

// Wajib unggah 2 foto bukti sesuai SOP MPPL
$upId = handleImageUpload($_FILES['foto_identitas'] ?? [], 'bukti', true);
if (!$upId['ok']) {
    setFlash('error', 'Foto Bukti Identitas (STNK/KTM): ' . $upId['error']);
    header('Location: ../dashboard.php?verify_id=' . $itemId . '#sop-modal');
    exit;
}

$upHo = handleImageUpload($_FILES['foto_serah_terima'] ?? [], 'bukti', true);
if (!$upHo['ok']) {
    setFlash('error', 'Foto Penerima Bersama Barang: ' . $upHo['error']);
    header('Location: ../dashboard.php?verify_id=' . $itemId . '#sop-modal');
    exit;
}

$pdo->beginTransaction();
try {
    $countBa = (int)$pdo->query("SELECT COUNT(*) FROM handovers")->fetchColumn() + 1;
    $baNumber = sprintf('BA/LF-PNC/%s/%03d', date('Y/m'), $countBa);

    $stmtHo = $pdo->prepare("
        INSERT INTO handovers (
            ba_number, item_id, verified_by_user_id, officer_name,
            recipient_name_nim, handover_date, identity_photo_path, handover_photo_path, verification_notes
        ) VALUES (
            :ba, :iid, :uid, :officer, :rec, :hdate, :idphoto, :hophoto, :notes
        )
    ");
    $stmtHo->execute([
        ':ba'      => $baNumber,
        ':iid'     => $itemId,
        ':uid'     => currentUser()['id'],
        ':officer' => $namaPetugas,
        ':rec'     => $namaPenerima,
        ':hdate'   => $tglDiambil,
        ':idphoto' => $upId['path'],
        ':hophoto' => $upHo['path'],
        ':notes'   => $catatan,
    ]);

    $stmtUpd = $pdo->prepare("UPDATE items SET status = 'dikembalikan', custody_location = :cloc WHERE id = :id");
    $stmtUpd->execute([
        ':cloc' => 'Telah Diambil oleh ' . $namaPenerima,
        ':id'   => $itemId,
    ]);

    writeAuditLog($pdo, 'VERIFY_HANDOVER', $item['report_code'], "Verifikasi SOP selesai oleh {$namaPetugas}. Diserahkan ke {$namaPenerima} (No. BA: {$baNumber}).");
    $pdo->commit();

    setFlash('success', "Verifikasi berhasil! Status {$item['report_code']} berubah menjadi 'Sudah Dikembalikan' (No. BA: {$baNumber}).");
} catch (Throwable $e) {
    $pdo->rollBack();
    setFlash('error', 'Terjadi kesalahan saat menyimpan verifikasi: ' . $e->getMessage());
}

header('Location: ../dashboard.php');
exit;