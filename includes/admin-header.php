<?php
require_once __DIR__ . '/admin-helpers.php';

$adminTitle = $adminTitle ?? 'Admin RaffxyNest';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= asset('css/admin.css'); ?>">
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="admin-shell">
        <?php include __DIR__ . '/admin-sidebar.php'; ?>
        <div class="admin-main">
            <header class="admin-topbar">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.16em] text-blue-600">RaffxyNest CMS</p>
                    <h1 class="text-2xl font-black"><?= e($adminTitle); ?></h1>
                </div>
                <div class="text-right text-sm font-bold text-slate-500">
                    <p><?= e(current_admin_name()); ?></p>
                    <a class="text-blue-600 hover:underline" href="<?= url('index.php'); ?>" target="_blank">View Website</a>
                </div>
            </header>
            <main class="admin-content">
                <?php admin_flash_markup(); ?>
