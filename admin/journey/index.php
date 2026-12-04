<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Journey';
$journeyItems = fetch_all('SELECT * FROM journey ORDER BY sort_order, id');

include __DIR__ . '/../../includes/admin-header.php';
?>

<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black">Journey</h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Kelola timeline perjalanan yang tampil di homepage.</p>
        </div>
        <a class="admin-btn" href="<?= url('admin/journey/create.php'); ?>">Tambah Journey</a>
    </div>

    <div class="mt-6 overflow-x-auto">
        <?php if (!$journeyItems): ?>
            <div class="rounded-2xl bg-slate-50 p-6 text-center text-sm font-bold text-slate-500">Belum ada journey.</div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Period</th>
                        <th>Active</th>
                        <th>Order</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($journeyItems as $item): ?>
                        <tr>
                            <td>
                                <p class="font-black"><?= e($item['title']); ?></p>
                                <p class="mt-1 text-sm font-semibold text-slate-500"><?= e($item['description']); ?></p>
                            </td>
                            <td><?= e($item['period_label']); ?></td>
                            <td><?= $item['is_active'] ? 'Ya' : 'Tidak'; ?></td>
                            <td><?= e((string)$item['sort_order']); ?></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a class="rounded-full bg-slate-900 px-3 py-2 text-xs font-black text-white" href="<?= url('admin/journey/edit.php?id=' . $item['id']); ?>">Edit</a>
                                    <form method="post" action="<?= url('admin/journey/delete.php'); ?>" data-confirm="Yakin mau menghapus journey ini?">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?= e((string)$item['id']); ?>">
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
