<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth_helper.php';

$pageTitle = 'Dashboard Laporan - PNC Lost & Found';
$headerTitle = 'Riwayat Laporan & Verifikasi Satpam';
$headerSubtitle = 'Rekapitulasi Transaksi, Serah Terima Digital SOP & Log Audit';

$user = currentUser();
$isStaff = $user && in_array($user['role'], ['admin', 'satpam'], true);
$selectedVerifyId = (int)($_GET['verify_id'] ?? 0);

$q = trim($_GET['q'] ?? '');
$sql = "
    SELECT i.*, c.name AS category_name, c.icon AS category_icon,
           h.id AS handover_id, h.ba_number, h.recipient_name_nim, h.handover_date,
           h.identity_photo_path, h.handover_photo_path
    FROM items i
    JOIN categories c ON i.category_id = c.id
    LEFT JOIN handovers h ON h.item_id = i.id
    WHERE 1=1
";
$params = [];
if ($q !== '') {
    $sql .= " AND (i.report_code LIKE :q1 OR i.item_name LIKE :q2 OR i.finder_name LIKE :q3 OR i.found_location LIKE :q4)";
    $like = '%' . $q . '%';
    $params = [':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like];
}
$sql .= " ORDER BY (i.status = 'diamankan') DESC, i.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

// Daftar barang yang masih diamankan untuk dropdown modal verifikasi Satpam
$pendingItems = $pdo->query("SELECT id, report_code, item_name, custody_location FROM items WHERE status = 'diamankan' ORDER BY id DESC")->fetchAll();

// Ambil 15 log audit terbaru
$auditLogs = $pdo->query("SELECT * FROM audit_logs ORDER BY id DESC LIMIT 15")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section>
    <div class="section-header-flex">
        <div>
            <h2>Tabel Log Riwayat Laporan Barang</h2>
            <p>Data terhubung langsung dengan database MySQL.</p>
            <?php if (!$isStaff): ?>
                <span class="rbac-mahasiswa-badge" style="display:inline-block;">ℹ️ Mode Mahasiswa/Tamu: Hanya melihat log &amp; mencetak Berita Acara. Verifikasi serah terima &amp; hapus data khusus Satpam/Admin.</span>
            <?php endif; ?>
        </div>
        <a href="lapor.php" class="view-all-link">+ Buat Laporan Baru</a>
    </div>

    <div class="search-filter-card" style="margin-top:1.25rem;">
        <form action="dashboard.php" method="GET" class="search-form-unified">
            <div class="search-bar-unified">
                <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari ID laporan, nama barang, pelapor, atau lokasi...">
                <button type="submit" class="btn-search-unified"><span>Cari Log</span></button>
            </div>
        </form>
    </div>

    <div class="table-responsive" style="overflow-x:auto;">
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID Laporan</th>
                    <th>Nama Barang &amp; Kategori</th>
                    <th>Pelapor</th>
                    <th>Lokasi Penemuan / Pos</th>
                    <th>Tanggal Masuk</th>
                    <th>Status Terkini</th>
                    <th>Aksi / Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $row): ?>
                    <tr>
                        <td><strong><?= e($row['report_code']) ?></strong></td>
                        <td>
                            <div class="table-item-cell">
                                <img src="<?= e($row['photo_path']) ?>" alt="<?= e($row['item_name']) ?>" class="table-item-thumb" onerror="this.src='assets/images/default-item.svg'">
                                <div class="table-item-info">
                                    <span class="table-item-title"><?= e($row['item_name']) ?></span>
                                    <span class="table-item-cat"><?= e($row['category_icon'] . ' ' . $row['category_name']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td><?= e($row['finder_name']) ?><br><small><?= e($row['finder_nim_nidn']) ?></small></td>
                        <td><?= e($row['found_location']) ?><br><small><strong>Pos:</strong> <?= e($row['custody_location']) ?></small></td>
                        <td><?= date('d/m/Y', strtotime($row['found_date'])) ?></td>
                        <td>
                            <?php if ($row['status'] === 'diamankan'): ?>
                                <span class="status-badge status-diamankan">Diamankan / Belum Diambil</span>
                            <?php else: ?>
                                <span class="status-badge status-dikembalikan">Sudah Dikembalikan / Diambil</span>
                                <br><small>Penerima: <?= e($row['recipient_name_nim']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-btn-group">
                                <?php if ($row['status'] === 'diamankan'): ?>
                                    <?php if ($isStaff): ?>
                                        <a href="dashboard.php?verify_id=<?= (int)$row['id'] ?>#sop-modal" class="btn-verify-satpam">👮 Verifikasi Klaim</a>
                                    <?php else: ?>
                                        <span class="btn-completed" style="background:#FEF3C7;color:#92400E;">Menunggu Pemilik</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="berita_acara.php?item_id=<?= (int)$row['id'] ?>" target="_blank" class="btn-print-ba">🖨️ Berita Acara</a>
                                <?php endif; ?>

                                <?php if ($isStaff): ?>
                                    <form action="actions/process_delete.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus laporan <?= e($row['report_code']) ?> secara permanen?');">
                                        <input type="hidden" name="item_id" value="<?= (int)$row['id'] ?>">
                                        <button type="submit" class="btn-delete-item">🗑️ Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Log Audit Permanen -->
<section class="audit-log-section">
    <h3>🛡️ Log Audit Permanen Sistem (15 Aktivitas Terakhir)</h3>
    <p style="margin-bottom:1rem;color:var(--text-muted);font-size:0.9rem;">Setiap pelaporan, verifikasi serah terima Satpam, dan penghapusan data tercatat otomatis demi akuntabilitas.</p>
    <div style="overflow-x:auto;">
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aktor &amp; Peran</th>
                    <th>Aksi</th>
                    <th>Kode Laporan</th>
                    <th>Keterangan Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($auditLogs as $log): ?>
                    <tr>
                        <td><small><?= e($log['created_at']) ?></small></td>
                        <td><strong><?= e($log['actor_name']) ?></strong> (<?= e($log['actor_role']) ?>)</td>
                        <td><code><?= e($log['action_type']) ?></code></td>
                        <td><?= e($log['target_report_code'] ?? '-') ?></td>
                        <td><?= e($log['details']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php if ($isStaff): ?>
<!-- Modal Verifikasi SOP Satpam -->
<div id="sop-modal" class="modal-overlay">
    <a href="dashboard.php" class="modal-backdrop-close" aria-label="Tutup Modal"></a>
    <div class="modal-content">
        <div class="modal-header">
            <h3>👮 Digital SOP Verifikasi Klaim Barang (Satpam)</h3>
            <a href="dashboard.php" class="modal-close-btn" aria-label="Tutup Modal">&times;</a>
        </div>
        <div class="modal-body">
            <div class="sop-instruction-box">
                <strong>Prosedur Keamanan Wajib Satpam:</strong> Petugas wajib mengunggah foto bukti identitas (STNK/KTM) dan foto serah terima fisik barang sebelum mengubah status menjadi <em>Sudah Dikembalikan</em>.
            </div>

            <form action="actions/process_verify.php" method="POST" enctype="multipart/form-data">
                <div style="margin-bottom:1.25rem;">
                    <label for="item_id">Pilih ID Laporan yang Diproses:</label>
                    <select id="item_id" name="item_id" required>
                        <?php foreach ($pendingItems as $pItem): ?>
                            <option value="<?= (int)$pItem['id'] ?>" <?= $selectedVerifyId === (int)$pItem['id'] ? 'selected' : '' ?>>
                                <?= e($pItem['report_code'] . ' - ' . $pItem['item_name'] . ' (' . $pItem['custody_location'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sop-upload-grid">
                    <div class="sop-upload-card">
                        <span class="sop-upload-icon">🪪</span>
                        <label for="foto_identitas">Foto Bukti Identitas (STNK/KTM): *</label>
                        <input type="file" id="foto_identitas" name="foto_identitas" accept="image/*" required>
                    </div>
                    <div class="sop-upload-card">
                        <span class="sop-upload-icon">📸</span>
                        <label for="foto_serah_terima">Foto Penerima Bersama Barang: *</label>
                        <input type="file" id="foto_serah_terima" name="foto_serah_terima" accept="image/*" required>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.25rem;">
                    <div>
                        <label for="nama_penerima">Nama &amp; NIM Penerima / Pemilik: *</label>
                        <input type="text" id="nama_penerima" name="nama_penerima" placeholder="Contoh: Ahmad Rizky (202601009)" required>
                    </div>
                    <div>
                        <label for="tgl_diambil">Tanggal Diambil / Serah Terima: *</label>
                        <input type="date" id="tgl_diambil" name="tgl_diambil" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div style="margin-bottom:1.25rem;">
                    <label for="nama_petugas_satpam">Nama Petugas Satpam: *</label>
                    <input type="text" id="nama_petugas_satpam" name="nama_petugas_satpam" value="<?= e($user['full_name']) ?>" required>
                </div>

                <div style="margin-bottom:1.25rem;">
                    <label for="catatan_verifikasi">Catatan Verifikasi:</label>
                    <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="2" placeholder="Kecocokan ciri barang, nomor seri, atau STNK..."></textarea>
                </div>

                <div style="margin-bottom:1.5rem;">
                    <input type="checkbox" id="sop_confirm" name="sop_confirm" required>
                    <label for="sop_confirm">Saya menyatakan telah memvalidasi fisik barang dan bukti identitas asli sesuai SOP Kampus PNC.</label>
                </div>

                <div style="display:flex;gap:1rem;justify-content:flex-end;">
                    <a href="dashboard.php" style="padding:0.75rem 1.4rem;text-decoration:none;color:var(--text-muted);font-weight:600;">Batal</a>
                    <button type="submit" style="background:#059669;">✓ Simpan &amp; Ubah ke 'Sudah Dikembalikan'</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>