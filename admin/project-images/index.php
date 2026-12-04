<?php
require_once __DIR__ . '/../../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Project Images';
$projectFilter = (int)($_GET['project_id'] ?? 0);
$projects = fetch_all('SELECT id, title FROM projects ORDER BY project_type, sort_order, id');
$where = [];
$params = [];

if ($projectFilter > 0) {
    $where[] = 'project_images.project_id = ?';
    $params[] = $projectFilter;
}

$sql =
    'SELECT project_images.*, projects.title project_title, projects.slug project_slug
     FROM project_images
     JOIN projects ON projects.id = project_images.project_id';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY projects.sort_order, projects.id, project_images.sort_order, project_images.id';
$images = fetch_all($sql, $params);

include __DIR__ . '/../../includes/admin-header.php';
?>

<section class="admin-card">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-black">Project Images</h2>
            <p class="mt-1 text-sm font-semibold text-slate-500">Kelola screenshot project yang tampil di halaman detail dan lightbox.</p>
        </div>
        <a class="admin-btn" href="<?= url('admin/project-images/create.php'); ?>">Tambah Screenshot</a>
    </div>

    <form method="get" class="mt-6 grid gap-3 md:grid-cols-[1fr_auto]">
        <select class="admin-select" name="project_id">
            <option value="0">Semua Project</option>
            <?php foreach ($projects as $project): ?>
                <option value="<?= e((string)$project['id']); ?>" <?= (int)$project['id'] === $projectFilter ? 'selected' : ''; ?>><?= e($project['title']); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="admin-btn" type="submit">Filter</button>
    </form>

    <div class="mt-6 overflow-x-auto">
        <?php if (!$images): ?>
            <div class="rounded-2xl bg-slate-50 p-6 text-center text-sm font-bold text-slate-500">Belum ada screenshot project.</div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Caption</th>
                        <th>Type</th>
                        <th>Order</th>
                        <th>Image</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($images as $image): ?>
                        <tr>
                            <td>
                                <p class="font-black"><?= e($image['project_title']); ?></p>
                                <p class="mt-1 text-xs font-bold text-slate-500"><?= e($image['project_slug']); ?></p>
                            </td>
                            <td><?= e($image['caption']); ?></td>
                            <td><?= admin_badge($image['image_type']); ?></td>
                            <td><?= e((string)$image['sort_order']); ?></td>
                            <td class="text-xs font-bold text-slate-500"><?= e($image['image']); ?></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a class="rounded-full bg-slate-900 px-3 py-2 text-xs font-black text-white" href="<?= url('admin/project-images/edit.php?id=' . $image['id']); ?>">Edit</a>
                                    <form method="post" action="<?= url('admin/project-images/delete.php'); ?>" data-confirm="Yakin mau menghapus screenshot ini? File gambar akan ikut dihapus jika aman.">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?= e((string)$image['id']); ?>">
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
