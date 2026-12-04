<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Visual Works';
$categoryFilter = $_GET['category'] ?? '';
$where = [];
$params = [];

if ($categoryFilter !== '' && in_array($categoryFilter, VISUAL_CATEGORIES, true)) {
    $where[] = 'category = ?';
    $params[] = $categoryFilter;
}

$sql = 'SELECT * FROM visual_works';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY sort_order, id';
$visualWorks = fetch_all($sql, $params);

include __DIR__ . '/../../includes/admin-header.php';
?>

<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black">Visual Works</h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Kelola galeri fotografi perkeretaapian yang tampil di public website.</p>
        </div>
        <a class="admin-btn" href="<?= url('admin/visual-works/create.php'); ?>">Tambah Visual Work</a>
    </div>

    <form method="get" class="mt-6 grid gap-3 md:grid-cols-[1fr_auto]">
        <select class="admin-select" name="category">
            <option value="">Semua Kategori</option>
            <?php foreach (VISUAL_CATEGORIES as $category): ?>
                <option value="<?= e($category); ?>" <?= selected_value($categoryFilter, $category); ?>><?= e($category); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="admin-btn" type="submit">Filter</button>
    </form>

    <div class="mt-6 overflow-x-auto">
        <?php if (!$visualWorks): ?>
            <div class="rounded-2xl bg-slate-50 p-6 text-center text-sm font-bold text-slate-500">Belum ada visual works.</div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Featured</th>
                        <th>Active</th>
                        <th>Order</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($visualWorks as $item): ?>
                        <tr>
                            <td>
                                <p class="font-black"><?= e($item['title']); ?></p>
                                <p class="mt-1 text-xs font-bold text-slate-500"><?= e($item['image']); ?></p>
                            </td>
                            <td><?= admin_badge($item['category']); ?></td>
                            <td><?= e($item['location']); ?></td>
                            <td><?= $item['is_featured'] ? 'Ya' : 'Tidak'; ?></td>
                            <td><?= $item['is_active'] ? 'Ya' : 'Tidak'; ?></td>
                            <td><?= e((string)$item['sort_order']); ?></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a class="rounded-full bg-slate-900 px-3 py-2 text-xs font-black text-white" href="<?= url('admin/visual-works/edit.php?id=' . $item['id']); ?>">Edit</a>
                                    <form method="post" action="<?= url('admin/visual-works/delete.php'); ?>" data-confirm="Yakin mau menghapus visual work ini? File gambar akan ikut dihapus jika aman.">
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
