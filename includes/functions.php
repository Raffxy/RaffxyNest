<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): ?PDO
{
    global $pdo;
    return $pdo instanceof PDO ? $pdo : null;
}

function db_available(): bool
{
    return db() !== null;
}

function base_url(): string
{
    global $baseUrl;
    return rtrim($baseUrl, '/');
}

function url(string $path = ''): string
{
    $base = base_url();
    $path = ltrim($path, '/');

    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return ($base === '' ? '' : $base) . '/' . $path;
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function url_path(string $path = ''): string
{
    return url($path);
}

function asset_path(string $path): string
{
    return asset($path);
}

function asset_file_exists(string $path): bool
{
    return is_file(dirname(__DIR__) . '/assets/' . ltrim($path, '/'));
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    return is_string($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']);
}

function requireAdmin(): void
{
    if (!isLoggedIn()) {
        redirect('admin/login.php');
    }
}

function current_admin_name(): string
{
    return $_SESSION['admin_name'] ?? 'Admin';
}

function slugify(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/i', '-', $value) ?? '';
    $value = trim($value, '-');
    return $value !== '' ? $value : 'item-' . time();
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function post_value(string $key, string $default = ''): string
{
    return trim((string)($_POST[$key] ?? $default));
}

function checked_value(mixed $value): string
{
    return !empty($value) ? 'checked' : '';
}

function selected_value(string $current, string $expected): string
{
    return $current === $expected ? 'selected' : '';
}

function safe_upload_dir(string $relativeDir): string
{
    $relativeDir = trim(str_replace('\\', '/', $relativeDir), '/');
    $allowed = ['assets/images/profile', 'assets/images/projects', 'assets/images/visual-works'];
    $isAllowed = false;

    foreach ($allowed as $prefix) {
        if ($relativeDir === $prefix || str_starts_with($relativeDir, $prefix . '/')) {
            $isAllowed = true;
            break;
        }
    }

    if (!$isAllowed) {
        throw new RuntimeException('Folder upload tidak diizinkan.');
    }

    $fullPath = dirname(__DIR__) . '/' . $relativeDir;
    if (!is_dir($fullPath)) {
        mkdir($fullPath, 0775, true);
    }

    return $fullPath;
}

function uploadImage(string $field, string $relativeDir, ?string $oldPath = null): ?string
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal. Coba ulangi lagi.');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 2MB.');
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($extension, $allowedExtensions, true)) {
        throw new RuntimeException('Format gambar harus jpg, jpeg, png, atau webp.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowedMime, true)) {
        throw new RuntimeException('Tipe file gambar tidak valid.');
    }

    $fullDir = safe_upload_dir($relativeDir);
    $safeName = slugify(pathinfo($file['name'], PATHINFO_FILENAME));
    $filename = $safeName . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    $target = $fullDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Gagal menyimpan gambar.');
    }

    $relativePath = trim(str_replace('\\', '/', $relativeDir), '/') . '/' . $filename;
    $relativePath = preg_replace('#^assets/#', '', $relativePath) ?? $relativePath;

    if ($oldPath) {
        deleteImage($oldPath);
    }

    return $relativePath;
}

function deleteImage(?string $path): void
{
    if (!$path) {
        return;
    }

    $path = trim(str_replace('\\', '/', $path), '/');
    $systemAssets = ['images/og-placeholder.svg'];
    if (in_array($path, $systemAssets, true)) {
        return;
    }

    $safePrefixes = ['images/profile/', 'images/projects/', 'images/visual-works/'];
    $isSafe = false;
    foreach ($safePrefixes as $prefix) {
        if (str_starts_with($path, $prefix)) {
            $isSafe = true;
            break;
        }
    }

    if (!$isSafe) {
        return;
    }

    $fullPath = realpath(dirname(__DIR__) . '/assets/' . $path);
    $assetsRoot = realpath(dirname(__DIR__) . '/assets/images');

    if ($fullPath && $assetsRoot && str_starts_with($fullPath, $assetsRoot) && is_file($fullPath)) {
        unlink($fullPath);
    }
}

function fetch_one(string $sql, array $params = []): ?array
{
    if (!db_available()) {
        return null;
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

function fetch_all(string $sql, array $params = []): array
{
    if (!db_available()) {
        return [];
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function execute_query(string $sql, array $params = []): bool
{
    if (!db_available()) {
        return false;
    }

    $stmt = db()->prepare($sql);
    return $stmt->execute($params);
}
