<?php
require_once __DIR__ . '/includes/public-data.php';
require_once __DIR__ . '/includes/project-card.php';
require_once __DIR__ . '/includes/visual-card.php';

$settings = public_site_settings();

if (is_post() && ($_POST['form_type'] ?? '') === 'contact') {
    [$ok, $message] = store_contact_message($_POST);
    flash($ok ? 'success' : 'error', $message);
    redirect('index.php#contact');
}

$pageTitle = $settings['meta_title'];
$pageDescription = $settings['meta_description'];
$mainProjects = public_projects('main');
$labProjects = public_projects('lab');
$featuredProjects = public_projects(null, true);
$visualWorks = public_visual_works(true);
$skills = public_skills_grouped();
$journey = public_journey();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
    <section id="home" class="relative overflow-hidden px-4 py-16 md:py-24">
        <div class="blob blob-yellow left-[6%] top-16"></div>
        <div class="blob blob-mint right-[8%] top-28"></div>
        <div class="mx-auto grid max-w-6xl items-center gap-10 lg:grid-cols-[1.05fr_0.95fr]">
            <div class="reveal-up">
                <p class="mb-4 inline-flex rounded-full border border-black/10 bg-white px-4 py-2 text-sm font-bold text-primary shadow-sm"><?= e($settings['tagline']); ?></p>
                <h1 class="font-heading text-5xl font-bold leading-[1.02] md:text-7xl"><?= e($settings['hero_title']); ?></h1>
                <p class="mt-5 max-w-2xl font-heading text-2xl font-semibold leading-tight md:text-4xl"><?= e($settings['hero_subtitle']); ?></p>
                <p class="mt-5 max-w-xl text-lg leading-8 text-muted"><?= e($settings['hero_description']); ?></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="<?= url_path('projects.php'); ?>" class="rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-blue-700 focus-ring">Lihat Project</a>
                    <a href="<?= url_path('visual-works.php'); ?>" class="rounded-full border border-black/10 bg-white px-6 py-3 text-sm font-bold text-ink transition hover:-translate-y-0.5 hover:bg-skysoft focus-ring">Lihat Visual Works</a>
                </div>
            </div>

            <div class="hero-visual reveal-up">
                <div class="hero-photo-wrap">
                    <?php $profileImage = $settings['profile_image'] ?: 'images/profile/rafie.jpg'; ?>
                    <?php if ($profileImage && asset_file_exists($profileImage)): ?>
                        <img class="aspect-[4/5] w-full rounded-[1.55rem] object-cover" src="<?= asset_path($profileImage); ?>" alt="Foto Rafie">
                    <?php else: ?>
                        <?php render_branded_placeholder('Foto Rafie', 'Profile Preview', 'blue', 'aspect-[4/5] rounded-[1.55rem]'); ?>
                    <?php endif; ?>
                    <div class="hero-badges">
                        <span>Web Developer</span>
                        <span>Railway Photographer</span>
                        <span>Digital Project Builder</span>
                        <span>PHP / MySQL / JavaScript</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-wrap" aria-labelledby="featured-title">
        <div class="section-heading reveal-up">
            <p class="section-kicker">Featured Works</p>
            <h2 id="featured-title" class="section-title">Featured Works</h2>
            <p class="section-subtitle">Beberapa karya yang paling mewakili perjalanan gw di web development dan visual perkeretaapian.</p>
        </div>
        <div class="bento-grid">
            <?php foreach ($featuredProjects as $index => $project): ?>
                <?php render_project_card($project, $index === 0 ? 'large' : 'default'); ?>
            <?php endforeach; ?>
            <article class="project-card bento-visual reveal-up">
                <button type="button" class="h-full w-full text-left focus-ring" data-lightbox data-lightbox-placeholder="true" data-lightbox-title="Railway Photography" data-lightbox-category="Visual Works" data-lightbox-location="Lintas dan Stasiun" data-lightbox-caption="Galeri fotografi perkeretaapian tentang momen, cahaya, komposisi, dan cerita di balik lintasan.">
                    <?php render_branded_placeholder('Railway Photography', 'Visual Works', 'coral', 'aspect-video rounded-[1.6rem]'); ?>
                    <div class="project-card-body">
                        <h3 class="font-heading text-2xl font-bold leading-tight">Railway Photography</h3>
                        <p class="mt-2 text-sm leading-6 text-muted">Galeri visual perkeretaapian yang menangkap momen lintasan, stasiun, livery, dan suasana perjalanan.</p>
                    </div>
                </button>
            </article>
        </div>
    </section>

    <section class="section-wrap" aria-labelledby="main-projects-title">
        <div class="section-heading reveal-up">
            <p class="section-kicker">Project Aktif</p>
            <h2 id="main-projects-title" class="section-title">Project yang Sudah Bisa Dipakai</h2>
            <p class="section-subtitle">Project yang sudah gw bangun sampai bisa berjalan dan digunakan, baik sebagai sistem, website informasi, maupun simulasi.</p>
        </div>
        <div class="card-grid">
            <?php foreach ($mainProjects as $project): ?>
                <?php render_project_card($project); ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-wrap" aria-labelledby="lab-title">
        <div class="section-heading reveal-up">
            <p class="section-kicker">Project Lab</p>
            <h2 id="lab-title" class="section-title">Project Lab</h2>
            <p class="section-subtitle">Beberapa project eksperimen yang pernah gw bikin, tapi masih perlu pengembangan lebih lanjut dari sisi fitur, tampilan, atau stabilitas sistem.</p>
        </div>
        <div class="card-grid">
            <?php foreach ($labProjects as $project): ?>
                <?php render_project_card($project); ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-wrap" aria-labelledby="visual-title">
        <div class="section-heading reveal-up">
            <p class="section-kicker">Visual Works</p>
            <h2 id="visual-title" class="section-title">Visual Works</h2>
            <p class="section-subtitle">Selain ngoding, gw juga suka motret dunia perkeretaapian. Buat gw, fotografi kereta bukan cuma dokumentasi, tapi juga soal momen, cahaya, komposisi, dan cerita di balik lintasan.</p>
        </div>
        <div class="visual-grid visual-preview-grid">
            <?php foreach (array_slice($visualWorks, 0, 4) as $index => $item): ?>
                <?php render_visual_card($item, $index, true); ?>
            <?php endforeach; ?>
        </div>
        <div class="mt-10 text-center">
            <a href="<?= url_path('visual-works.php'); ?>" class="inline-flex rounded-full bg-ink px-6 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-primary focus-ring">Buka Galeri Lengkap</a>
        </div>
    </section>

    <section id="skills" class="section-wrap" aria-labelledby="skills-title">
        <div class="section-heading reveal-up">
            <p class="section-kicker">Skills</p>
            <h2 id="skills-title" class="section-title">Skill yang Gw Pakai</h2>
            <p class="section-subtitle">Beberapa skill dan tools yang sering gw pakai buat bikin website, sistem, dan karya visual.</p>
        </div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-5">
            <?php foreach ($skills as $category => $items): ?>
                <article class="content-panel reveal-up">
                    <h3 class="font-heading text-xl font-bold"><?= e($category); ?></h3>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <?php foreach ($items as $skill): ?>
                            <span class="tech-pill"><?= e($skill); ?></span>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="journey" class="section-wrap" aria-labelledby="journey-title">
        <div class="section-heading reveal-up">
            <p class="section-kicker">Journey</p>
            <h2 id="journey-title" class="section-title">Perjalanan Gw</h2>
            <p class="section-subtitle">Dari belajar dasar coding, mulai bikin website sendiri, eksplor database dan UI, sampai akhirnya ngumpulin project dan karya visual di RaffxyNest.</p>
        </div>
        <div class="mx-auto max-w-3xl">
            <?php foreach ($journey as $item): ?>
                <article class="timeline-item reveal-up">
                    <span class="timeline-dot <?= e($item['color']); ?>"></span>
                    <div class="rounded-[1.5rem] border border-black/10 bg-white p-5 shadow-sm">
                        <h3 class="font-heading text-xl font-bold"><?= e($item['title']); ?></h3>
                        <p class="mt-2 text-sm leading-7 text-muted"><?= e($item['description']); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="contact" class="section-wrap" aria-labelledby="contact-title">
        <div class="grid gap-8 rounded-[2rem] border border-black/10 bg-white p-6 shadow-soft md:p-8 lg:grid-cols-[0.9fr_1.1fr]">
            <div class="reveal-up">
                <p class="section-kicker">Contact</p>
                <h2 id="contact-title" class="section-title">Mau ngobrol soal project?</h2>
                <p class="mt-4 leading-8 text-muted">Kalau lu punya ide website, mau tanya soal project, atau mau connect soal fotografi perkeretaapian, bisa hubungi gw lewat sini.</p>
                <div class="mt-6 grid gap-3 text-sm font-bold text-muted">
                    <p>Email: <?= e($settings['email']); ?></p>
                    <p>Instagram: <?= e($settings['instagram']); ?></p>
                    <p>GitHub: <?= e($settings['github']); ?></p>
                    <p>WhatsApp: <?= e($settings['whatsapp']); ?></p>
                </div>
            </div>
            <form class="contact-form reveal-up" action="<?= url_path('index.php#contact'); ?>" method="post" data-server-submit novalidate>
                <input type="hidden" name="form_type" value="contact">
                <label>Nama
                    <input type="text" name="name" placeholder="Nama lu" required>
                </label>
                <label>Email
                    <input type="email" name="email" placeholder="email@example.com" required>
                </label>
                <label>Pesan
                    <textarea name="message" rows="5" placeholder="Ceritain ide atau pesan lu..." required></textarea>
                </label>
                <button type="submit" class="rounded-full bg-primary px-6 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-blue-700 focus-ring">Kirim Pesan</button>
            </form>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
