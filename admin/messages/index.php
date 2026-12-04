<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Messages';
$statusFilter = $_GET['status'] ?? '';
$where = [];
$params = [];

if ($statusFilter !== '' && in_array($statusFilter, MESSAGE_STATUSES, true)) {
    $where[] = 'status = ?';
    $params[] = $statusFilter;
}

$sql = 'SELECT * FROM messages';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY created_at DESC, id DESC';
$messages = fetch_all($sql, $params);

include __DIR__ . '/../../includes/admin-header.php';
?>

<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black">Messages</h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Pesan dari contact form public website.</p>
        </div>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/messages/index.php?status=Unread'); ?>">Unread</a>
    </div>

    <form method="get" class="mt-6 grid gap-3 md:grid-cols-[1fr_auto]">
        <select class="admin-select" name="status">
            <option value="">Semua Status</option>
            <?php foreach (MESSAGE_STATUSES as $status): ?>
                <option value="<?= e($status); ?>" <?= selected_value($statusFilter, $status); ?>><?= e($status); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="admin-btn" type="submit">Filter</button>
    </form>

    <div class="mt-6 overflow-x-auto">
        <?php if (!$messages): ?>
            <div class="rounded-2xl bg-slate-50 p-6 text-center text-sm font-bold text-slate-500">Belum ada pesan.</div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                        <tr>
                            <td>
                                <p class="font-black"><?= e($message['name']); ?></p>
                                <p class="mt-1 text-xs font-bold text-slate-500"><?= e($message['email']); ?></p>
                            </td>
                            <td class="max-w-xl"><?= e(mb_strimwidth($message['message'], 0, 160, '...')); ?></td>
                            <td><?= admin_badge($message['status']); ?></td>
                            <td><?= e($message['created_at']); ?></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a class="rounded-full bg-slate-900 px-3 py-2 text-xs font-black text-white" href="<?= url('admin/messages/show.php?id=' . $message['id']); ?>">Buka</a>
                                    <?php if ($message['status'] !== 'Archived'): ?>
                                        <form method="post" action="<?= url('admin/messages/status.php'); ?>">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string)$message['id']); ?>">
                                            <input type="hidden" name="status" value="Archived">
                                            <button class="rounded-full bg-orange-500 px-3 py-2 text-xs font-black text-white" type="submit">Archive</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="post" action="<?= url('admin/messages/delete.php'); ?>" data-confirm="Yakin mau menghapus pesan ini?">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?= e((string)$message['id']); ?>">
                                        <button class="rounded-full bg-red-600 px-3 py-2 text-xs font-black text-white" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
