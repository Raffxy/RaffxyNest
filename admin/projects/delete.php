<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

if (!is_post()) {
    flash('error', 'Delete wajib menggunakan POST.');
    redirect('admin/projects/index.php');
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    flash('error', 'CSRF token tidak valid.');
    redirect('admin/projects/index.php');
}

$id = (int)($_POST['id'] ?? 0);
$project = $id > 0 ? fetch_one('SELECT * FROM projects WHERE id = ?', [$id]) : null;

if (!$project) {
    flash('error', 'Project tidak ditemukan.');
    redirect('admin/projects/index.php');
}

try {
    $images = fetch_all('SELECT image FROM project_images WHERE project_id = ?', [$id]);
    foreach ($images as $image) {
        deleteImage($image['image'] ?? null);
    }
    deleteImage($project['thumbnail'] ?? null);
    execute_query('DELETE FROM projects WHERE id = ?', [$id]);
    flash('success', 'Project berhasil dihapus.');
} catch (Throwable $exception) {
    flash('error', $exception->getMessage());
}

redirect('admin/projects/index.php');
