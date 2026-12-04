<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Projects';
$typeFilter = $_GET['project_type'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$where = [];
$params = [];

if ($typeFilter !== '' && array_key_exists($typeFilter, PROJECT_TYPES)) {
    $where[] = 'project_type = ?';
    $params[] = $typeFilter;
}

if ($statusFilter !== '' && in_array($statusFilter, PROJECT_STATUSES, true)) {
    $where[] = 'status = ?';
    $params[] = $statusFilter;
}

$sql = 'SELECT * FROM projects';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY project_type, sort_order, id';
$projects = fetch_all($sql, $params);

include __DIR__ . '/../../includes/admin-header.php';
?>

<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black">Daftar Project</h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Kelola project utama dan Project Lab yang tampil di website.</p>
        </div>
        <a class="admin-btn" href="<?= url('admin/projects/create.php'); ?>">Tambah Project</a>
    </div>

    <form method="get" class="mt-6 grid gap-3 md:grid-cols-[1fr_1fr_auto]">
        <select class="admin-select" name="project_type">
            <option value="">Semua Tipe</option>
            <?php foreach (PROJECT_TYPES as $key => $label): ?>
                <option value="<?= e($key); ?>" <?= selected_value($typeFilter, $key); ?>><?= e($label); ?></option>
            <?php endforeach; ?>
        </select>
        <select class="admin-select" name="status">
            <option value="">Semua Status</option>
            <?php foreach (PROJECT_STATUSES as $status): ?>
                <option value="<?= e($status); ?>" <?= selected_value($statusFilter, $status); ?>><?= e($status); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="admin-btn" type="submit">Filter</button>
    </form>

    <div class="mt-6 overflow-x-auto">
        <?php if (!$projects): ?>
            <div class="rounded-2xl bg-slate-50 p-6 text-center text-sm font-bold text-slate-500">Belum ada project.</div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Active</th>
                        <th>Order</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td>
                                <p class="font-black"><?= e($project['title']); ?></p>
                                <p class="mt-1 text-xs font-bold text-slate-500"><?= e($project['slug']); ?> / <?= e($project['category']); ?></p>
                            </td>
                            <td><?= e(PROJECT_TYPES[$project['project_type']] ?? $project['project_type']); ?></td>
                            <td><?= admin_badge($project['status']); ?></td>
                            <td><?= $project['is_featured'] ? 'Ya' : 'Tidak'; ?></td>
                            <td><?= $project['is_active'] ? 'Ya' : 'Tidak'; ?></td>
                            <td><?= e((string)$project['sort_order']); ?></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a class="rounded-full bg-slate-900 px-3 py-2 text-xs font-black text-white" href="<?= url('admin/projects/edit.php?id=' . $project['id']); ?>">Edit</a>
                                    <form method="post" action="<?= url('admin/projects/delete.php'); ?>" data-confirm="Yakin mau menghapus project ini? Relasi fitur, tech stack, dan gambar akan ikut dibersihkan.">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?= e((string)$project['id']); ?>">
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
