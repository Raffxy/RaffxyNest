<?php
require_once __DIR__ . '/../config/app.php';

if (!function_exists('render_badge_class')) {
    function render_badge_class(string $accent): string
    {
        $classes = [
            'blue' => 'bg-primary text-white',
            'yellow' => 'bg-yellowx text-ink',
            'coral' => 'bg-coral text-white',
            'mint' => 'bg-mint text-ink',
        ];

        return $classes[$accent] ?? 'bg-primary text-white';
    }
}

if (!function_exists('render_branded_placeholder')) {
    function render_branded_placeholder(string $label, string $kicker = 'RaffxyNest Preview', string $accent = 'blue', string $class = ''): void
    {
        $badgeClass = render_badge_class($accent);
        ?>
        <div class="branded-placeholder <?= e($class); ?>">
            <div class="placeholder-grid"></div>
            <div class="placeholder-blob placeholder-blob-one"></div>
            <div class="placeholder-blob placeholder-blob-two"></div>
            <div class="placeholder-content">
                <span class="placeholder-kicker <?= e($badgeClass); ?>"><?= e($kicker); ?></span>
                <div class="placeholder-copy">
                    <p class="placeholder-brand">RaffxyNest</p>
                    <h3 class="placeholder-title"><?= e($label); ?></h3>
                    <p class="placeholder-note">Preview siap diganti dengan aset asli.</p>
                </div>
            </div>
        </div>
        <?php
    }
}

if (!function_exists('render_project_media')) {
    function render_project_media(array $project, string $pathKey = 'thumbnail', string $class = 'aspect-[4/3]'): void
    {
        $path = $project[$pathKey] ?? '';

        if ($path && asset_file_exists($path)) {
            ?>
            <img class="<?= e($class); ?> w-full object-cover" src="<?= asset_path($path); ?>" alt="Preview <?= e($project['name']); ?>">
            <?php
            return;
        }

        render_branded_placeholder($project['name'], $project['category'], $project['accent'] ?? 'blue', $class);
    }
}

if (!function_exists('render_project_card')) {
    function render_project_card(array $project, string $variant = 'default'): void
    {
        $isLarge = $variant === 'large';
        $cardClass = $isLarge ? 'bento-featured' : '';
        ?>
        <article class="project-card reveal-up <?= e($cardClass); ?>">
            <div class="overflow-hidden rounded-[1.6rem] border border-black/10 bg-white">
                <?php render_project_media($project, 'thumbnail', 'aspect-video'); ?>
            </div>
            <div class="project-card-body">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full <?= e(render_badge_class($project['accent'] ?? 'blue')); ?> px-3 py-1 text-xs font-black"><?= e($project['status']); ?></span>
                    <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-bold text-muted"><?= e($project['category']); ?></span>
                </div>
                <h3 class="mt-3 font-heading <?= $isLarge ? 'text-3xl' : 'text-2xl'; ?> font-bold leading-tight"><?= e($project['name']); ?></h3>
                <p class="mt-2 text-sm leading-6 text-muted"><?= e($project['short_description']); ?></p>
                <div class="project-tech-stack">
                    <?php foreach (array_slice($project['tech_stack'], 0, $isLarge ? 5 : 3) as $tech): ?>
                        <span class="tech-pill"><?= e($tech); ?></span>
                    <?php endforeach; ?>
                </div>
                <a href="<?= url_path('projects.php?slug=' . $project['slug']); ?>" class="project-card-button">Lihat Detail</a>
            </div>
        </article>
        <?php
    }
}
