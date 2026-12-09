<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth_helper.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username / NIM / NIDN dan kata sandi wajib diisi.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, username, nim_nidn, full_name, email, phone, password_hash, role
             FROM users
             WHERE username = :username OR nim_nidn = :nim_nidn
             LIMIT 1"
        );
        $stmt->execute([
            ':username' => $username,
            ':nim_nidn' => $username,
        ]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'        => (int) $user['id'],
                'username'  => $user['username'],
                'nim_nidn'  => $user['nim_nidn'],
                'full_name' => $user['full_name'],
                'email'     => $user['email'],
                'phone'     => $user['phone'],
                'role'      => $user['role'],
            ];

            if (function_exists('writeAuditLog')) {
                writeAuditLog($pdo, 'LOGIN', null, 'Pengguna berhasil login ke sistem.');
            }
            if (function_exists('setFlash')) {
                setFlash('success', 'Selamat datang kembali, ' . $user['full_name'] . '!');
            }

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username / NIM / NIDN atau kata sandi tidak valid.';
        }
    }
}

$flash = function_exists('getFlash') ? getFlash() : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PNC Lost &amp; Found Campus</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="login-wrapper">
        <header class="login-header">
            <img src="Logo-PNC-3.png" alt="Logo PNC" class="login-logo">
            <h1>PNC Lost &amp; Found Portal Campus</h1>
            <p>Silakan login terlebih dahulu untuk mengakses sistem</p>
        </header>

        <main>
            <section>
                <h2>Login Pengguna Sistem</h2>

                <?php if ($flash): ?>
                    <div class="flash-alert flash-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <div class="login-error-alert" style="display:block;" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <fieldset>
                        <legend>Masuk ke Akun Anda</legend>

                        <label for="username">Username / NIM / NIDN:</label><br>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan NIM, NIDN, atau Username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required
                            autofocus
                        ><br><br>

                        <label for="password">Kata Sandi:</label><br>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan Kata Sandi"
                            required
                        ><br><br>

                        <button type="submit" style="width:100%;">Masuk ke Sistem</button>
                    </fieldset>
                </form>

                <div class="login-demo-box">
                    <h4>💡 Akun Uji Coba (Klik untuk Isi Otomatis):</h4>
                    <div class="demo-account-list">
                        <button type="button" class="demo-account-btn" onclick="quickFill('admin', 'admin123')">
                            <span><strong>Admin:</strong> <code>admin</code> / <code>admin123</code></span>
                            <span class="badge" style="background:#EFF6FF;color:#1D4ED8;">Akses Penuh</span>
                        </button>
                        <button type="button" class="demo-account-btn" onclick="quickFill('satpam', 'satpam123')">
                            <span><strong>Satpam:</strong> <code>satpam</code> / <code>satpam123</code></span>
                            <span class="badge" style="background:#FEF3C7;color:#92400E;">Verifikasi SOP</span>
                        </button>
                        <button type="button" class="demo-account-btn" onclick="quickFill('mhs', 'mhs123')">
                            <span><strong>Mahasiswa:</strong> <code>mhs</code> / <code>mhs123</code></span>
                            <span class="badge" style="background:#ECFDF5;color:#065F46;">Lihat / Lapor</span>
                        </button>
                    </div>
                    <p style="margin-top:0.85rem;font-size:0.85rem;">
                        Atau <a href="index.php"><strong>lanjutkan ke Beranda Priority Feed tanpa login &rarr;</strong></a>
                    </p>
                </div>
            </section>
        </main>
    </div>

    <script>
        function quickFill(u, p) {
            document.getElementById('username').value = u;
            document.getElementById('password').value = p;
        }
    </script>
</body>
</html>