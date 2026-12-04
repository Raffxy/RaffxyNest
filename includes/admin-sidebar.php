<?php
$adminNav = [
    ['Dashboard', 'admin/dashboard.php'],
    ['Site Settings', 'admin/settings/index.php'],
    ['Projects', 'admin/projects/index.php'],
    ['Project Images', 'admin/project-images/index.php'],
    ['Visual Works', 'admin/visual-works/index.php'],
    ['Skills', 'admin/skills/index.php'],
    ['Journey', 'admin/journey/index.php'],
    ['Messages', 'admin/messages/index.php'],
];
?>
<aside class="admin-sidebar">
    <a href="<?= url('admin/dashboard.php'); ?>" class="admin-brand">
        <span>RN</span>
        <strong>RaffxyNest</strong>
    </a>
    <nav class="mt-8 grid gap-2">
        <?php foreach ($adminNav as [$label, $href]): ?>
            <a class="admin-nav-link" href="<?= url($href); ?>"><?= e($label); ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="mt-auto grid gap-2 pt-8">
        <a class="admin-nav-link" href="<?= url('index.php'); ?>">View Website</a>
        <a class="admin-nav-link text-red-600" href="<?= url('admin/logout.php'); ?>">Logout</a>
    </div>
</aside>
