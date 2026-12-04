<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

if (!is_post()) {
    flash('error', 'Delete wajib menggunakan POST.');
    redirect('admin/project-images/index.php');
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    flash('error', 'CSRF token tidak valid.');
    redirect('admin/project-images/index.php');
}

$id = (int)($_POST['id'] ?? 0);
$image = $id > 0 ? fetch_one('SELECT * FROM project_images WHERE id = ?', [$id]) : null;

if (!$image) {
    flash('error', 'Screenshot tidak ditemukan.');
    redirect('admin/project-images/index.php');
}

try {
    deleteImage($image['image'] ?? null);
    execute_query('DELETE FROM project_images WHERE id = ?', [$id]);
    flash('success', 'Screenshot project berhasil dihapus.');
} catch (Throwable $exception) {
    flash('error', $exception->getMessage());
}

redirect('admin/project-images/index.php?project_id=' . (int)$image['project_id']);
