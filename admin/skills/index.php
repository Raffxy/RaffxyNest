<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Skills';
$categoryFilter = $_GET['category'] ?? '';
$where = [];
$params = [];

if ($categoryFilter !== '' && in_array($categoryFilter, SKILL_CATEGORIES, true)) {
    $where[] = 'category = ?';
    $params[] = $categoryFilter;
}

$sql = 'SELECT * FROM skills';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY FIELD(category, "Frontend", "Backend", "Tools", "Photography", "Exploring"), sort_order, id';
$skills = fetch_all($sql, $params);

include __DIR__ . '/../../includes/admin-header.php';
?>

<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black">Skills</h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Kelola skill yang tampil di homepage.</p>
        </div>
        <a class="admin-btn" href="<?= url('admin/skills/create.php'); ?>">Tambah Skill</a>
    </div>

    <form method="get" class="mt-6 grid gap-3 md:grid-cols-[1fr_auto]">
        <select class="admin-select" name="category">
            <option value="">Semua Kategori</option>
            <?php foreach (SKILL_CATEGORIES as $category): ?>
                <option value="<?= e($category); ?>" <?= selected_value($categoryFilter, $category); ?>><?= e($category); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="admin-btn" type="submit">Filter</button>
    </form>

    <div class="mt-6 overflow-x-auto">
        <?php if (!$skills): ?>
            <div class="rounded-2xl bg-slate-50 p-6 text-center text-sm font-bold text-slate-500">Belum ada skill.</div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Level</th>
                        <th>Active</th>
                        <th>Order</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($skills as $skill): ?>
                        <tr>
                            <td class="font-black"><?= e($skill['name']); ?></td>
                            <td><?= admin_badge($skill['category']); ?></td>
                            <td><?= e($skill['level_text']); ?></td>
                            <td><?= $skill['is_active'] ? 'Ya' : 'Tidak'; ?></td>
                            <td><?= e((string)$skill['sort_order']); ?></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a class="rounded-full bg-slate-900 px-3 py-2 text-xs font-black text-white" href="<?= url('admin/skills/edit.php?id=' . $skill['id']); ?>">Edit</a>
                                    <form method="post" action="<?= url('admin/skills/delete.php'); ?>" data-confirm="Yakin mau menghapus skill ini?">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?= e((string)$skill['id']); ?>">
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
