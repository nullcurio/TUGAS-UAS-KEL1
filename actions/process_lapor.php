<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/upload_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../lapor.php');
    exit;
}

$namaBarang   = trim($_POST['nama_barang'] ?? '');
$categoryId   = (int)($_POST['category_id'] ?? 0);
$deskripsi    = trim($_POST['deskripsi'] ?? '');
$tglDitemukan = trim($_POST['tgl_ditemukan'] ?? '');
$wktDitemukan = trim($_POST['waktu_ditemukan'] ?? '');
$lokasi       = trim($_POST['lokasi'] ?? '');
$posPenitipan = trim($_POST['pos_penitipan'] ?? 'Pos Satpam Gedung Utama');
$namaPenemu   = trim($_POST['nama_penemu'] ?? '');
$nimPenemu    = trim($_POST['nim_penemu'] ?? '');
$emailPenemu  = trim($_POST['email_penemu'] ?? '');
$hpPenemu     = trim($_POST['hp_penemu'] ?? '');

if ($namaBarang === '' || $categoryId <= 0 || $deskripsi === '' || $tglDitemukan === '' || $lokasi === '' || $namaPenemu === '' || $nimPenemu === '' || !filter_var($emailPenemu, FILTER_VALIDATE_EMAIL)) {
    setFlash('error', 'Validasi gagal: Pastikan seluruh kolom wajib terisi dengan format yang benar.');
    header('Location: ../lapor.php');
    exit;
}

$upload = handleImageUpload($_FILES['foto_barang'] ?? [], 'barang', false);
if (!$upload['ok']) {
    setFlash('error', $upload['error']);
    header('Location: ../lapor.php');
    exit;
}
$photoPath = $upload['path'] ?? 'assets/images/default-item.svg';

// Generate kode laporan otomatis (#LF-1011, dst.)
$maxId = (int)$pdo->query("SELECT COALESCE(MAX(id), 1000) FROM items")->fetchColumn();
$reportCode = '#LF-' . (1000 + $maxId + 1);
$userId = currentUser()['id'] ?? null;

$stmt = $pdo->prepare("
    INSERT INTO items (
        report_code, category_id, reported_by_user_id, item_name, description,
        found_date, found_time, found_location, custody_location, photo_path,
        finder_name, finder_nim_nidn, finder_email, finder_phone, status
    ) VALUES (
        :rcode, :cat, :uid, :iname, :desc,
        :fdate, :ftime, :floc, :cloc, :photo,
        :fname, :fnim, :femail, :fphone, 'diamankan'
    )
");
$stmt->execute([
    ':rcode'  => $reportCode,
    ':cat'    => $categoryId,
    ':uid'    => $userId,
    ':iname'  => $namaBarang,
    ':desc'   => $deskripsi,
    ':fdate'  => $tglDitemukan,
    ':ftime'  => $wktDitemukan !== '' ? $wktDitemukan : null,
    ':floc'   => $lokasi,
    ':cloc'   => $posPenitipan,
    ':photo'  => $photoPath,
    ':fname'  => $namaPenemu,
    ':fnim'   => $nimPenemu,
    ':femail' => $emailPenemu,
    ':fphone' => $hpPenemu,
]);

writeAuditLog($pdo, 'CREATE_REPORT', $reportCode, "Laporan barang baru '{$namaBarang}' ditemukan di {$lokasi} oleh {$namaPenemu}.");
setFlash('success', "Laporan barang berhasil disimpan dengan kode {$reportCode} dan tampil di Priority Feed!");
header('Location: ../index.php');
exit;