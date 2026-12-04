<?php
require_once __DIR__ . '/../config/app.php';

$navItems = [
    ['label' => 'Home', 'href' => url_path('index.php')],
    ['label' => 'Projects', 'href' => url_path('projects.php')],
    ['label' => 'Visual Works', 'href' => url_path('visual-works.php')],
    ['label' => 'Skills', 'href' => url_path('index.php#skills')],
    ['label' => 'Journey', 'href' => url_path('index.php#journey')],
    ['label' => 'Contact', 'href' => url_path('index.php#contact')],
];
?>
<header class="sticky top-4 z-40 px-4">
    <nav class="mx-auto max-w-6xl rounded-full border border-black/10 bg-white/80 px-4 py-3 shadow-soft backdrop-blur-xl">
        <div class="flex items-center justify-between gap-4">
            <a href="<?= url_path('index.php'); ?>" class="flex items-center gap-2 rounded-full focus-ring" aria-label="RaffxyNest Home">
                <span class="grid h-9 w-9 place-items-center rounded-full bg-primary text-sm font-black text-white">RN</span>
                <span class="font-heading text-lg font-bold tracking-normal">RaffxyNest</span>
            </a>

            <div class="hidden items-center gap-1 lg:flex">
                <?php foreach ($navItems as $item): ?>
                    <a href="<?= e($item['href']); ?>" class="nav-link"><?= e($item['label']); ?></a>
                <?php endforeach; ?>
            </div>

            <div class="flex items-center gap-2">
                <a href="<?= url_path('projects.php'); ?>" class="hidden rounded-full bg-primary px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-blue-700 focus-ring sm:inline-flex">Lihat Project</a>
                <button class="mobile-menu-toggle rounded-full border border-black/10 bg-white p-2.5 text-ink transition hover:bg-skysoft focus-ring lg:hidden" type="button" aria-label="Buka menu" aria-expanded="false">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
            </div>
        </div>

        <div class="mobile-menu hidden pt-4 lg:hidden">
            <div class="grid gap-2 rounded-[1.5rem] bg-skysoft/80 p-3">
                <?php foreach ($navItems as $item): ?>
                    <a href="<?= e($item['href']); ?>" class="rounded-full px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-white focus-ring"><?= e($item['label']); ?></a>
                <?php endforeach; ?>
                <a href="<?= url_path('projects.php'); ?>" class="rounded-full bg-primary px-4 py-2.5 text-center text-sm font-bold text-white focus-ring">Lihat Project</a>
            </div>
        </div>
    </nav>
</header>
