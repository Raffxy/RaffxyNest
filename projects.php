<?php
require_once __DIR__ . '/includes/public-data.php';
require_once __DIR__ . '/includes/project-card.php';

$slug = $_GET['slug'] ?? '';
$project = $slug !== '' ? public_project_by_slug($slug) : null;
$pageTitle = $slug !== '' && $project ? $project['name'] . ' - RaffxyNest' : 'Projects - RaffxyNest';
$pageDescription = $slug !== '' && $project ? $project['short_description'] : 'Daftar project utama dan Project Lab RaffxyNest.';
$mainProjects = public_projects('main');
$labProjects = public_projects('lab');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';

if ($slug !== '') {
    include __DIR__ . '/pages/project-detail.php';
    include __DIR__ . '/includes/footer.php';
    return;
}
?>

<main>
    <section class="mx-auto max-w-6xl px-4 py-16">
        <div class="max-w-3xl reveal-up">
            <p class="section-kicker">Projects</p>
            <h1 class="font-heading text-5xl font-bold leading-tight md:text-7xl">Project web yang jadi tempat gw belajar dan berkembang.</h1>
            <p class="mt-5 text-lg leading-8 text-muted">Di sini ada project yang sudah bisa dipakai dan Project Lab yang masih jujur sebagai ruang eksperimen.</p>
        </div>
    </section>

    <section class="section-wrap" aria-labelledby="ready-projects">
        <div class="section-heading reveal-up">
            <p class="section-kicker">Project Aktif</p>
            <h2 id="ready-projects" class="section-title">Project yang Sudah Bisa Dipakai</h2>
            <p class="section-subtitle">Sistem, website informasi, dan simulasi yang sudah punya alur penggunaan jelas.</p>
        </div>
        <div class="card-grid">
            <?php foreach ($mainProjects as $project): ?>
                <?php render_project_card($project); ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-wrap" aria-labelledby="lab-projects">
        <div class="section-heading reveal-up">
            <p class="section-kicker">Project Lab</p>
            <h2 id="lab-projects" class="section-title">Project Lab</h2>
            <p class="section-subtitle">Prototype dan eksperimen yang masih perlu dirapikan, dikembangkan, atau diuji lagi.</p>
        </div>
        <div class="card-grid">
            <?php foreach ($labProjects as $project): ?>
                <?php render_project_card($project); ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
