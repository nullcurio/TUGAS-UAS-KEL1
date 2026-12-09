<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth_helper.php';

$pageTitle = 'Laporkan Barang Ditemukan - PNC Lost & Found';
$headerTitle = 'Formulir Pelaporan Barang Ditemukan';
$headerSubtitle = 'Pusat Informasi & Layanan Pengembalian Barang Kampus';

$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
$user = currentUser();

require_once __DIR__ . '/includes/header.php';
?>

<section>
    <h2>Formulir Pelaporan Barang Ditemukan</h2>
    <p>Menemukan barang milik orang lain? Isi formulir di bawah ini dan serahkan barang ke Pos Satpam Pusat.</p>

    <div class="sop-instruction-box" style="margin-bottom:1.5rem;">
        <strong>SOP Pelaporan Barang Kampus:</strong> Laporan akan tersimpan ke database dengan status resmi <span class="status-badge status-diamankan" style="padding:0.2rem 0.6rem;font-size:0.75rem;">Diamankan / Belum Diambil</span>.
    </div>

    <form action="actions/process_lapor.php" method="POST" enctype="multipart/form-data">
        <fieldset>
            <legend>Informasi &amp; Detail Barang yang Ditemukan</legend>

            <label for="nama_barang">Nama / Jenis Barang Ditemukan:</label><br>
            <input type="text" id="nama_barang" name="nama_barang" placeholder="Contoh: Dompet Kulit Cokelat, Flashdisk 32GB" required maxlength="120"><br><br>

            <label for="category_id">Kategori Barang:</label><br>
            <select id="category_id" name="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>"><?= e($cat['icon'] . ' ' . $cat['name']) ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <label for="deskripsi">Deskripsi &amp; Ciri-Ciri Khusus Barang:</label><br>
            <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Sebutkan warna, merek, stiker, atau ciri khusus lainnya..." required></textarea><br><br>

            <label for="tgl_ditemukan">Tanggal Ditemukan:</label><br>
            <input type="date" id="tgl_ditemukan" name="tgl_ditemukan" value="<?= date('Y-m-d') ?>" required><br><br>

            <label for="waktu_ditemukan">Waktu Ditemukan:</label><br>
            <input type="time" id="waktu_ditemukan" name="waktu_ditemukan" value="<?= date('H:i') ?>"><br><br>

            <label for="lokasi">Lokasi Spesifik Penemuan:</label><br>
            <input type="text" id="lokasi" name="lokasi" placeholder="Misal: Meja Kantin Utama / Lab Komputer 3" required><br><br>

            <label for="pos_penitipan">Pos Satpam Tempat Penitipan Barang:</label><br>
            <select id="pos_penitipan" name="pos_penitipan" required>
                <option value="Pos Satpam Gedung Utama">Pos Satpam Gedung Utama</option>
                <option value="Pos Satpam Parkir Barat">Pos Satpam Parkir Barat</option>
                <option value="Pos Satpam Gedung Elektro">Pos Satpam Gedung Elektro</option>
                <option value="Pos Satpam Pusat">Pos Satpam Pusat</option>
            </select><br><br>

            <label for="foto_barang">Unggah Foto Barang yang Ditemukan (JPG/PNG/WEBP, Maks 5MB):</label><br>
            <input type="file" id="foto_barang" name="foto_barang" accept="image/*"><br>
            <small>*Foto akan disimpan secara permanen di folder <code>assets/uploads/barang/</code>.</small>
        </fieldset>

        <br>

        <fieldset>
            <legend>Informasi Kontak Penemu</legend>

            <label for="nama_penemu">Nama Lengkap Penemu:</label><br>
            <input type="text" id="nama_penemu" name="nama_penemu" value="<?= e($user['full_name'] ?? '') ?>" required><br><br>

            <label for="nim_penemu">NIM / NIDN Penemu:</label><br>
            <input type="text" id="nim_penemu" name="nim_penemu" value="<?= e($user['nim_nidn'] ?? '') ?>" required><br><br>

            <label for="email_penemu">Email Kampus / Aktif:</label><br>
            <input type="email" id="email_penemu" name="email_penemu" value="<?= e($user['email'] ?? '') ?>" required><br><br>

            <label for="hp_penemu">No. WhatsApp / Telepon:</label><br>
            <input type="tel" id="hp_penemu" name="hp_penemu" value="<?= e($user['phone'] ?? '') ?>" pattern="[0-9]{10,15}" required><br><br>

            <input type="checkbox" id="setuju" name="setuju" required>
            <label for="setuju">Saya bersedia menyerahkan barang ini ke Pos Satpam untuk diverifikasi pemiliknya.</label>
        </fieldset>

        <br>
        <button type="submit">Kirim Laporan Penemuan</button>
        <button type="reset">Bersihkan Form</button>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>