<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

if (!is_post()) {
    flash('error', 'Update status wajib menggunakan POST.');
    redirect('admin/messages/index.php');
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    flash('error', 'CSRF token tidak valid.');
    redirect('admin/messages/index.php');
}

$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!in_array($status, MESSAGE_STATUSES, true)) {
    flash('error', 'Status pesan tidak valid.');
    redirect('admin/messages/index.php');
}

$message = $id > 0 ? fetch_one('SELECT id FROM messages WHERE id = ?', [$id]) : null;
if (!$message) {
    flash('error', 'Pesan tidak ditemukan.');
    redirect('admin/messages/index.php');
}

execute_query('UPDATE messages SET status = ? WHERE id = ?', [$status, $id]);
flash('success', 'Status pesan berhasil diperbarui.');
redirect('admin/messages/show.php?id=' . $id);
