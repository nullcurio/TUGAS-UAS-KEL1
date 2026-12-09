<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth_helper.php';

$itemId = (int)($_GET['item_id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT i.*, c.name AS category_name, h.*
    FROM items i
    JOIN categories c ON i.category_id = c.id
    JOIN handovers h ON h.item_id = i.id
    WHERE i.id = :id LIMIT 1
");
$stmt->execute([':id' => $itemId]);
$data = $stmt->fetch();

if (!$data) {
    die('Data Berita Acara tidak ditemukan atau barang belum berstatus dikembalikan.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Serah Terima - <?= e($data['ba_number']) ?></title>
    <style>
        body { font-family: 'Times New Roman', serif; color: #111; max-width: 800px; margin: 20px auto; padding: 30px; border: 1px solid #ccc; }
        .kop { display: flex; align-items: center; gap: 16px; border-bottom: 3px double #000; padding-bottom: 12px; margin-bottom: 20px; }
        .kop img { width: 72px; height: 72px; object-fit: contain; }
        .kop-text { text-align: center; flex: 1; }
        .kop-text h2, .kop-text h3, .kop-text p { margin: 2px 0; }
        table.meta { width: 100%; border-collapse: collapse; margin: 16px 0; }
        table.meta td { padding: 6px 8px; border: 1px solid #444; vertical-align: top; }
        .photos { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 16px; }
        .photo-box { border: 1px solid #444; padding: 10px; text-align: center; }
        .photo-box img { max-width: 100%; max-height: 200px; object-fit: contain; }
        .ttd { display: grid; grid-template-columns: 1fr 1fr; text-align: center; margin-top: 40px; }
        @media print { .no-print { display: none; } body { border: none; margin: 0; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:16px;text-align:right;">
        <button onclick="window.print()" style="padding:8px 16px;background:#007DCC;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:bold;">🖨️ Cetak / Simpan PDF</button>
    </div>

    <div class="kop">
        <img src="Logo-PNC-3.png" alt="Logo PNC">
        <div class="kop-text">
            <h3>POLITEKNIK NEGERI CILACAP</h3>
            <h2>UNIT KEAMANAN &amp; LAYANAN LOST AND FOUND</h2>
            <p>Jl. Dr. Soetomo No. 1, Sidakaya, Cilacap Selatan, Kabupaten Cilacap, Jawa Tengah</p>
        </div>
    </div>

    <div style="text-align:center;margin-bottom:18px;">
        <h3 style="text-decoration:underline;margin-bottom:4px;">BERITA ACARA SERAH TERIMA BARANG TEMUAN</h3>
        <p style="margin:0;">Nomor: <strong><?= e($data['ba_number']) ?></strong></p>
    </div>

    <p>Pada hari ini, tanggal <strong><?= date('d-m-Y', strtotime($data['handover_date'])) ?></strong>, telah dilakukan verifikasi kepemilikan dan serah terima barang temuan kampus dengan rincian sebagai berikut:</p>

    <table class="meta">
        <tr><td width="32%"><strong>Kode Laporan</strong></td><td><?= e($data['report_code']) ?></td></tr>
        <tr><td><strong>Nama Barang</strong></td><td><?= e($data['item_name']) ?> (Kategori: <?= e($data['category_name']) ?>)</td></tr>
        <tr><td><strong>Deskripsi &amp; Ciri</strong></td><td><?= e($data['description']) ?></td></tr>
        <tr><td><strong>Lokasi &amp; Tgl Ditemukan</strong></td><td><?= e($data['found_location']) ?> (<?= date('d-m-Y', strtotime($data['found_date'])) ?>)</td></tr>
        <tr><td><strong>Petugas Verifikator (Satpam)</strong></td><td><?= e($data['officer_name']) ?></td></tr>
        <tr><td><strong>Penerima / Pemilik Sah</strong></td><td><?= e($data['recipient_name_nim']) ?></td></tr>
        <tr><td><strong>Catatan Verifikasi SOP</strong></td><td><?= e($data['verification_notes'] ?: 'Identitas dan ciri fisik barang telah sesuai.') ?></td></tr>
    </table>

    <div class="photos">
        <div class="photo-box">
            <p><strong>Lampiran 1: Bukti Identitas (KTM/STNK)</strong></p>
            <img src="<?= e($data['identity_photo_path']) ?>" alt="Bukti Identitas">
        </div>
        <div class="photo-box">
            <p><strong>Lampiran 2: Dokumentasi Serah Terima</strong></p>
            <img src="<?= e($data['handover_photo_path']) ?>" alt="Bukti Serah Terima">
        </div>
    </div>

    <div class="ttd">
        <div>
            <p>Petugas Keamanan / Satpam,</p>
            <br><br><br>
            <p><strong>( <?= e($data['officer_name']) ?> )</strong></p>
        </div>
        <div>
            <p>Penerima / Pemilik Barang,</p>
            <br><br><br>
            <p><strong>( <?= e($data['recipient_name_nim']) ?> )</strong></p>
        </div>
    </div>
</body>
</html>