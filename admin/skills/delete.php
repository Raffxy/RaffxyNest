<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

if (!is_post()) {
    flash('error', 'Delete wajib menggunakan POST.');
    redirect('admin/skills/index.php');
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    flash('error', 'CSRF token tidak valid.');
    redirect('admin/skills/index.php');
}

$id = (int)($_POST['id'] ?? 0);
$skill = $id > 0 ? fetch_one('SELECT * FROM skills WHERE id = ?', [$id]) : null;

if (!$skill) {
    flash('error', 'Skill tidak ditemukan.');
    redirect('admin/skills/index.php');
}

execute_query('DELETE FROM skills WHERE id = ?', [$id]);
flash('success', 'Skill berhasil dihapus.');
redirect('admin/skills/index.php');
