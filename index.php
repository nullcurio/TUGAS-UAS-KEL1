<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth_helper.php';

$pageTitle = 'Beranda - PNC Lost & Found Campus';
$headerTitle = 'PNC Lost & Found Portal Campus';
$headerSubtitle = 'Pusat Informasi & Pelaporan Barang Hilang atau Ditemukan di Lingkungan Kampus';

// Hitung statistik real-time dari database
$stats = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'diamankan' THEN 1 ELSE 0 END) AS diamankan,
        SUM(CASE WHEN status = 'dikembalikan' THEN 1 ELSE 0 END) AS dikembalikan
    FROM items
")->fetch();

// Ambil kategori & jumlah item per kategori
$categories = $pdo->query("
    SELECT c.*, COUNT(i.id) AS total_items
    FROM categories c
    LEFT JOIN items i ON i.category_id = c.id
    GROUP BY c.id
    ORDER BY c.id ASC
")->fetchAll();

// Filter pencarian & kategori dari query string
$q = trim($_GET['q'] ?? '');
$catFilter = trim($_GET['kategori'] ?? '');

$sql = "
    SELECT i.*, c.slug AS category_slug, c.name AS category_name, c.icon AS category_icon,
           h.ba_number, h.recipient_name_nim, h.handover_date
    FROM items i
    JOIN categories c ON i.category_id = c.id
    LEFT JOIN handovers h ON h.item_id = i.id
    WHERE 1=1
";
$params = [];

if ($catFilter !== '' && $catFilter !== 'all') {
    $sql .= " AND c.slug = :cat";
    $params[':cat'] = $catFilter;
}
if ($q !== '') {
    $sql .= " AND (i.item_name LIKE :q1 OR i.description LIKE :q2 OR i.found_location LIKE :q3 OR i.finder_name LIKE :q4 OR i.report_code LIKE :q5)";
    $like = '%' . $q . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
    $params[':q4'] = $like;
    $params[':q5'] = $like;
}

// PRIORITY FEED: status 'diamankan' wajib tampil paling atas, lalu urut terbaru
$sql .= " ORDER BY (i.status = 'diamankan') DESC, i.found_date DESC, i.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <h2>Selamat Datang di PNC Portal Lost &amp; Found</h2>
    <p>Kehilangan barang di area kampus? Atau menemukan barang milik orang lain? Laporkan segera melalui platform ini untuk mempercepat proses pengembalian!</p>
</section>

<section class="stats-section">
    <h2>Statistik Laporan Sistem (Real-Time)</h2>
    <table border="1" cellpadding="8" cellspacing="0" class="stats-table">
        <thead>
            <tr>
                <th>Total Laporan Masuk</th>
                <th>Diamankan / Belum Diambil</th>
                <th>Sudah Dikembalikan / Diambil</th>
            </tr>
        </thead>
        <tbody>
            <tr align="center">
                <td><?= (int)($stats['total'] ?? 0) ?></td>
                <td><?= (int)($stats['diamankan'] ?? 0) ?></td>
                <td><?= (int)($stats['dikembalikan'] ?? 0) ?></td>
            </tr>
        </tbody>
    </table>
</section>

<section class="found-categories-card" id="catalog-section">
    <div class="section-header-flex">
        <div>
            <h3>Katalog Kategori Barang Ditemukan</h3>
            <p>Klik kategori di bawah ini untuk memfilter langsung daftar barang temuan:</p>
        </div>
        <a href="index.php" class="view-all-link">Lihat Semua Temuan (Reset) &rarr;</a>
    </div>

    <div class="category-grid">
        <?php foreach ($categories as $cat): ?>
            <?php if ($cat['slug'] === 'lainnya' && (int)$cat['total_items'] === 0) continue; ?>
            <a href="index.php?kategori=<?= urlencode($cat['slug']) ?>#priority-feed-section"
               class="category-card <?= $catFilter === $cat['slug'] ? 'active' : '' ?>"
               style="text-decoration:none;color:inherit;">
                <div class="category-icon-wrapper icon-elektronik" style="font-size:1.5rem;">
                    <?= e($cat['icon']) ?>
                </div>
                <div class="category-info">
                    <h4><?= e($cat['name']) ?></h4>
                    <span><?= (int)$cat['total_items'] ?> Barang Tercatat</span>
                </div>
                <span class="category-badge-arrow">&rarr;</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="search-filter-card">
    <form action="index.php#priority-feed-section" method="GET" class="search-form-unified">
        <?php if ($catFilter !== ''): ?>
            <input type="hidden" name="kategori" value="<?= e($catFilter) ?>">
        <?php endif; ?>
        <div class="search-bar-unified">
            <input type="search" id="search-input" name="q" value="<?= e($q) ?>" placeholder="Cari kode laporan, nama barang, pelapor, atau lokasi penemuan...">
            <button type="submit" class="btn-search-unified"><span>Cari Barang</span></button>
        </div>
    </form>
</section>

<section class="priority-feed-section" id="priority-feed-section">
    <div class="priority-feed-header">
        <div>
            <h2>Priority Feed Laporan Barang (<?= count($items) ?> Data)</h2>
            <p>Barang berstatus <strong>Diamankan / Belum Diambil</strong> otomatis diprioritaskan di baris teratas.</p>
        </div>
        <span class="priority-feed-badge">🔥 Prioritas Aktif</span>
    </div>

    <?php if (empty($items)): ?>
        <div class="flash-alert flash-warning">Tidak ada data barang yang sesuai dengan filter pencarian Anda.</div>
    <?php endif; ?>

    <?php foreach ($items as $item): ?>
        <?php $isDiamankan = ($item['status'] === 'diamankan'); ?>
        <article class="<?= $isDiamankan ? 'priority-card' : 'completed-card' ?>">
            <div class="<?= $isDiamankan ? 'priority-card-header' : 'completed-card-header' ?>">
                <div>
                    <h3><span class="item-type-icon"><?= e($item['category_icon']) ?></span> <?= e($item['item_name']) ?></h3>
                    <p><small>ID Laporan: <strong><?= e($item['report_code']) ?></strong> | Pelapor: <?= e($item['finder_name']) ?> | <?= date('d M Y', strtotime($item['found_date'])) ?></small></p>
                </div>
                <div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
                    <?php if ($isDiamankan): ?>
                        <span class="priority-tag">🔥 PRIORITAS KLAIM</span>
                        <span class="status-badge status-diamankan">Diamankan / Belum Diambil</span>
                    <?php else: ?>
                        <span class="status-badge status-dikembalikan">Sudah Dikembalikan / Diambil</span>
                    <?php endif; ?>
                </div>
            </div>

            <figure>
                <img src="<?= e($item['photo_path']) ?>" alt="Foto <?= e($item['item_name']) ?>" onerror="this.src='assets/images/default-item.svg'">
                <figcaption>Kategori: <?= e($item['category_name']) ?></figcaption>
            </figure>

            <p><strong>Lokasi Penemuan:</strong> <?= e($item['found_location']) ?></p>
            <p><strong>Deskripsi &amp; Ciri:</strong> <?= e($item['description']) ?></p>

            <?php if ($isDiamankan): ?>
                <div class="priority-custody-box">
                    <span>📍 <strong>Posisi Fisik Barang:</strong> Disimpan &amp; diamankan di <strong><?= e($item['custody_location']) ?></strong>. Bawa kartu identitas (KTM/STNK) untuk verifikasi kepemilikan.</span>
                </div>
                <div class="priority-card-actions">
                    <?php if ($user && in_array($user['role'], ['admin', 'satpam'], true)): ?>
                        <a href="dashboard.php?verify_id=<?= (int)$item['id'] ?>#sop-modal" class="btn-claim-priority">👮 Verifikasi &amp; Serah Terima (Satpam) &raquo;</a>
                    <?php endif; ?>
                    <a href="dashboard.php">Lihat di Riwayat Laporan</a>
                </div>
            <?php else: ?>
                <p><strong>Status Serah Terima:</strong> Telah diverifikasi dan diserahkan kepada <strong><?= e($item['recipient_name_nim'] ?? 'Pemilik Sah') ?></strong> pada <?= e($item['handover_date'] ?? '-') ?> (No. BA: <code><?= e($item['ba_number'] ?? '-') ?></code>).</p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>