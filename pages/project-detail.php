<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/project-card.php';
?>

<?php if (!$project): ?>
    <main class="mx-auto max-w-4xl px-4 py-20">
        <section class="rounded-[2rem] border border-black/10 bg-white p-8 text-center shadow-soft md:p-12">
            <span class="inline-flex rounded-full bg-coral px-4 py-1.5 text-sm font-black text-white">404 Project</span>
            <h1 class="mt-5 font-heading text-4xl font-bold md:text-5xl">Project tidak ditemukan</h1>
            <p class="mx-auto mt-4 max-w-xl leading-7 text-muted">Slug project yang lu buka belum ada di data RaffxyNest V1. Coba balik ke halaman Projects buat lihat daftar yang tersedia.</p>
            <a href="<?= url_path('projects.php'); ?>" class="mt-7 inline-flex rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-blue-700 focus-ring">Kembali ke Projects</a>
        </section>
    </main>
<?php else: ?>
    <main>
        <section class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-16 lg:grid-cols-[0.95fr_1.05fr]">
            <div class="reveal-up">
                <a href="<?= url_path('projects.php'); ?>" class="inline-flex rounded-full border border-black/10 bg-white px-4 py-2 text-sm font-bold text-muted transition hover:-translate-y-0.5 hover:text-primary focus-ring">Kembali ke semua project</a>
                <div class="mt-6 flex flex-wrap items-center gap-2">
                    <span class="rounded-full <?= e(render_badge_class($project['accent'] ?? 'blue')); ?> px-4 py-1.5 text-sm font-black"><?= e($project['status']); ?></span>
                    <span class="rounded-full border border-black/10 bg-white px-4 py-1.5 text-sm font-bold text-muted"><?= e($project['category']); ?></span>
                    <span class="rounded-full border border-black/10 bg-white px-4 py-1.5 text-sm font-bold text-muted"><?= e($project['year']); ?></span>
                </div>
                <h1 class="mt-6 font-heading text-4xl font-bold leading-tight md:text-6xl"><?= e($project['name']); ?></h1>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-muted"><?= e($project['short_description']); ?></p>
            </div>
            <div class="reveal-up overflow-hidden rounded-[2rem] border border-black/10 bg-white shadow-soft">
                <?php render_project_media($project, 'thumbnail', 'aspect-[16/11]'); ?>
            </div>
        </section>

        <section class="mx-auto grid max-w-6xl gap-6 px-4 py-8 lg:grid-cols-[0.9fr_1.1fr]">
            <article class="content-panel reveal-up">
                <p class="section-kicker">Overview</p>
                <h2 class="section-title-sm">Project ini dibuat untuk apa?</h2>
                <p class="mt-4 leading-8 text-muted"><?= e($project['overview']); ?></p>
            </article>

            <article class="content-panel reveal-up">
                <p class="section-kicker">Fitur Utama</p>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <?php foreach ($project['features'] as $feature): ?>
                        <div class="rounded-2xl border border-black/10 bg-cream/60 px-4 py-3 text-sm font-bold text-ink"><?= e($feature); ?></div>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>

        <section class="mx-auto max-w-6xl px-4 py-8">
            <div class="mb-6 reveal-up">
                <p class="section-kicker">Screenshot Preview</p>
                <h2 class="section-title-sm">Beberapa tampilan dari project</h2>
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                <?php foreach ($project['screenshots'] as $index => $screenshot): ?>
                    <?php $hasImage = asset_file_exists($screenshot); ?>
                    <button
                        type="button"
                        class="group overflow-hidden rounded-[1.7rem] border border-black/10 bg-white text-left shadow-sm transition hover:-translate-y-1 hover:shadow-soft focus-ring reveal-up"
                        data-lightbox
                        data-lightbox-src="<?= $hasImage ? asset_path($screenshot) : ''; ?>"
                        data-lightbox-title="<?= e($project['name']); ?>"
                        data-lightbox-caption="<?= e('Screenshot preview ' . ($index + 1) . ' untuk ' . $project['name']); ?>"
                        data-lightbox-category="<?= e($project['category']); ?>"
                        data-lightbox-location="Project Preview"
                        data-lightbox-placeholder="<?= $hasImage ? 'false' : 'true'; ?>"
                    >
                        <?php if ($hasImage): ?>
                            <img class="aspect-video w-full object-cover transition duration-500 group-hover:scale-105" src="<?= asset_path($screenshot); ?>" alt="<?= e($project['name'] . ' screenshot ' . ($index + 1)); ?>">
                        <?php else: ?>
                            <?php render_branded_placeholder($project['name'] . ' #' . ($index + 1), 'Screenshot Preview', $project['accent'] ?? 'blue', 'aspect-video'); ?>
                        <?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="mx-auto grid max-w-6xl gap-6 px-4 py-8 lg:grid-cols-3">
            <article class="content-panel reveal-up lg:col-span-1">
                <p class="section-kicker">Tech Stack</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <?php foreach ($project['tech_stack'] as $tech): ?>
                        <span class="tech-pill"><?= e($tech); ?></span>
                    <?php endforeach; ?>
                </div>
            </article>
            <article class="content-panel reveal-up lg:col-span-1">
                <p class="section-kicker">Catatan Project</p>
                <p class="mt-4 leading-8 text-muted"><?= e($project['note']); ?></p>
            </article>
            <article class="content-panel reveal-up lg:col-span-1">
                <p class="section-kicker">Rencana Pengembangan</p>
                <ul class="mt-5 space-y-3">
                    <?php foreach ($project['roadmap'] as $item): ?>
                        <li class="flex gap-3 text-sm font-semibold text-muted"><span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-coral"></span><?= e($item); ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>
    </main>
<?php endif; ?>
