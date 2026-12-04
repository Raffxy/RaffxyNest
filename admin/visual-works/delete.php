<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

if (!is_post()) {
    flash('error', 'Delete wajib menggunakan POST.');
    redirect('admin/visual-works/index.php');
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    flash('error', 'CSRF token tidak valid.');
    redirect('admin/visual-works/index.php');
}

$id = (int)($_POST['id'] ?? 0);
$visual = $id > 0 ? fetch_one('SELECT * FROM visual_works WHERE id = ?', [$id]) : null;

if (!$visual) {
    flash('error', 'Visual work tidak ditemukan.');
    redirect('admin/visual-works/index.php');
}

try {
    deleteImage($visual['image'] ?? null);
    execute_query('DELETE FROM visual_works WHERE id = ?', [$id]);
    flash('success', 'Visual work berhasil dihapus.');
} catch (Throwable $exception) {
    flash('error', $exception->getMessage());
}

redirect('admin/visual-works/index.php');
