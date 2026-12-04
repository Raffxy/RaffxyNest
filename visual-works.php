<?php
require_once __DIR__ . '/includes/public-data.php';
require_once __DIR__ . '/includes/visual-card.php';

$pageTitle = 'Visual Works - RaffxyNest';
$pageDescription = 'Galeri fotografi perkeretaapian RaffxyNest berisi lokomotif, stasiun, livery spesial, trackside, night shot, dan momen perjalanan.';
$visualWorks = public_visual_works();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
    <section class="mx-auto max-w-6xl px-4 py-16">
        <div class="max-w-3xl reveal-up">
            <p class="section-kicker">Visual Works</p>
            <h1 class="font-heading text-5xl font-bold leading-tight md:text-7xl">Galeri kecil dari dunia perkeretaapian.</h1>
            <p class="mt-5 text-lg leading-8 text-muted">Selain ngoding, gw juga suka motret dunia perkeretaapian. Buat gw, fotografi kereta bukan cuma dokumentasi, tapi juga soal momen, cahaya, komposisi, dan cerita di balik lintasan.</p>
        </div>
    </section>

    <section class="section-wrap section-wide pt-0">
        <div class="filter-bar reveal-up" data-filter-group>
            <?php foreach (public_visual_categories() as $category): ?>
                <button type="button" class="filter-button <?= $category === 'Semua' ? 'is-active' : ''; ?>" data-filter="<?= e($category); ?>"><?= e($category); ?></button>
            <?php endforeach; ?>
        </div>

        <div class="visual-grid mt-8" data-gallery-grid>
            <?php foreach ($visualWorks as $index => $item): ?>
                <?php render_visual_card($item, $index); ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
