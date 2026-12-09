<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn(): bool {
    return isset($_SESSION['user']);
}

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        setFlash('warning', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        header('Location: login.php');
        exit;
    }
}

function requireStaffRole(): void {
    requireLogin();
    $role = $_SESSION['user']['role'] ?? 'mahasiswa';
    if (!in_array($role, ['admin', 'satpam'], true)) {
        setFlash('error', 'Akses ditolak! Tindakan ini hanya diizinkan untuk Satpam atau Admin.');
        header('Location: dashboard.php');
        exit;
    }
}

function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function writeAuditLog(PDO $pdo, string $actionType, ?string $reportCode, string $details): void {
    $user = currentUser();
    $userId = $user['id'] ?? null;
    $actorName = $user['full_name'] ?? 'Pengunjung / Tamu';
    $actorRole = $user['role'] ?? 'guest';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    $stmt = $pdo->prepare("
        INSERT INTO audit_logs (user_id, actor_name, actor_role, action_type, target_report_code, details, ip_address)
        VALUES (:uid, :aname, :arole, :atype, :rcode, :details, :ip)
    ");
    $stmt->execute([
        ':uid'     => $userId,
        ':aname'   => $actorName,
        ':arole'   => $actorRole,
        ':atype'   => $actionType,
        ':rcode'   => $reportCode,
        ':details' => $details,
        ':ip'      => $ip,
    ]);
}