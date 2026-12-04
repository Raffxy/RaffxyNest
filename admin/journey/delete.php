<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

if (!is_post()) {
    flash('error', 'Delete wajib menggunakan POST.');
    redirect('admin/journey/index.php');
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    flash('error', 'CSRF token tidak valid.');
    redirect('admin/journey/index.php');
}

$id = (int)($_POST['id'] ?? 0);
$journeyItem = $id > 0 ? fetch_one('SELECT * FROM journey WHERE id = ?', [$id]) : null;

if (!$journeyItem) {
    flash('error', 'Journey tidak ditemukan.');
    redirect('admin/journey/index.php');
}

execute_query('DELETE FROM journey WHERE id = ?', [$id]);
flash('success', 'Journey berhasil dihapus.');
redirect('admin/journey/index.php');
