<?php
function handleImageUpload(array $file, string $subDir, bool $required = false): array {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            return ['ok' => false, 'error' => 'File foto wajib diunggah.'];
        }
        return ['ok' => true, 'path' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Gagal mengunggah file (kode error: ' . $file['error'] . ').'];
    }

    $maxSize = 5 * 1024 * 1024; // Maks 5MB
    if ($file['size'] > $maxSize) {
        return ['ok' => false, 'error' => 'Ukuran foto maksimal 5 MB.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'error' => 'Format file tidak valid. Hanya diperbolehkan JPG, PNG, atau WEBP.'];
    }

    $rootDir = dirname(__DIR__);
    $targetDir = $rootDir . '/assets/uploads/' . $subDir;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $ext = $allowedMimes[$mime];
    $fileName = date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
    $destination = $targetDir . '/' . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['ok' => false, 'error' => 'Gagal memindahkan file ke folder assets/uploads/' . $subDir];
    }

    return ['ok' => true, 'path' => 'assets/uploads/' . $subDir . '/' . $fileName];
}