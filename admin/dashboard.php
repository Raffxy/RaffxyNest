<?php
require_once __DIR__ . '/../includes/admin-helpers.php';
requireAdmin();
require_database();

$adminTitle = 'Dashboard';
$stats = [
    'Project Utama' => (int)(fetch_one('SELECT COUNT(*) total FROM projects WHERE project_type = "main"')['total'] ?? 0),
    'Project Lab' => (int)(fetch_one('SELECT COUNT(*) total FROM projects WHERE project_type = "lab"')['total'] ?? 0),
    'Visual Works' => (int)(fetch_one('SELECT COUNT(*) total FROM visual_works')['total'] ?? 0),
    'Skills' => (int)(fetch_one('SELECT COUNT(*) total FROM skills')['total'] ?? 0),
    'Messages' => (int)(fetch_one('SELECT COUNT(*) total FROM messages')['total'] ?? 0),
    'Unread Messages' => (int)(fetch_one('SELECT COUNT(*) total FROM messages WHERE status = "Unread"')['total'] ?? 0),
];

include __DIR__ . '/../includes/admin-header.php';
?>
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <?php foreach ($stats as $label => $value): ?>
        <article class="admin-card">
            <p class="text-sm font-black text-slate-500"><?= e($label); ?></p>
            <p class="mt-3 text-4xl font-black"><?= e((string)$value); ?></p>
        </article>
    <?php endforeach; ?>
</section>

<section class="admin-card mt-6">
    <h2 class="text-xl font-black">Quick Action</h2>
    <div class="mt-4 flex flex-wrap gap-3">
        <a class="admin-btn" href="<?= url('admin/projects/create.php'); ?>">Tambah Project</a>
        <a class="admin-btn" href="<?= url('admin/project-images/create.php'); ?>">Tambah Screenshot</a>
        <a class="admin-btn" href="<?= url('admin/visual-works/create.php'); ?>">Tambah Visual Work</a>
        <a class="admin-btn" href="<?= url('admin/skills/create.php'); ?>">Tambah Skill</a>
        <a class="admin-btn" href="<?= url('admin/journey/create.php'); ?>">Tambah Journey</a>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/settings/index.php'); ?>">Edit Site Settings</a>
        <a class="admin-btn admin-btn-secondary" href="<?= url('admin/messages/index.php'); ?>">Lihat Pesan</a>
    </div>
</section>
<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
