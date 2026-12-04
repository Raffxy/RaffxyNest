<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

if (!is_post()) {
    flash('error', 'Delete wajib menggunakan POST.');
    redirect('admin/messages/index.php');
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    flash('error', 'CSRF token tidak valid.');
    redirect('admin/messages/index.php');
}

$id = (int)($_POST['id'] ?? 0);
$message = $id > 0 ? fetch_one('SELECT id FROM messages WHERE id = ?', [$id]) : null;

if (!$message) {
    flash('error', 'Pesan tidak ditemukan.');
    redirect('admin/messages/index.php');
}

execute_query('DELETE FROM messages WHERE id = ?', [$id]);
flash('success', 'Pesan berhasil dihapus.');
redirect('admin/messages/index.php');
