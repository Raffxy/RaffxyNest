<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/project-card.php';

if (!function_exists('render_visual_card')) {
    function render_visual_card(array $item, int $index = 0, bool $compact = false): void
    {
        $imagePath = $item['image'] ?? '';
        $hasImage = $imagePath && asset_file_exists($imagePath);
        $caption = $item['title'] . ' - ' . $item['caption'];
        $aspectClass = $compact ? 'aspect-[16/10]' : 'aspect-[4/3]';
        ?>
        <article class="visual-card reveal-up" data-category="<?= e($item['category']); ?>">
            <button
                type="button"
                class="group block h-full w-full overflow-hidden rounded-[1.7rem] border border-black/10 bg-white text-left shadow-sm transition hover:-translate-y-1 hover:shadow-soft focus-ring"
                data-lightbox
                data-lightbox-src="<?= $hasImage ? asset_path($imagePath) : ''; ?>"
                data-lightbox-title="<?= e($item['title']); ?>"
                data-lightbox-caption="<?= e($caption); ?>"
                data-lightbox-category="<?= e($item['category']); ?>"
                data-lightbox-location="<?= e($item['location']); ?>"
                data-lightbox-placeholder="<?= $hasImage ? 'false' : 'true'; ?>"
            >
                <div class="<?= e($aspectClass); ?> overflow-hidden">
                    <?php if ($hasImage): ?>
                        <img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" src="<?= asset_path($imagePath); ?>" alt="<?= e($item['title']); ?>">
                    <?php else: ?>
                        <?php render_branded_placeholder($item['title'], $item['category'], $index % 2 === 0 ? 'yellow' : 'mint', 'h-full'); ?>
                    <?php endif; ?>
                </div>
                <div class="p-4 md:p-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-skysoft px-3 py-1 text-xs font-black text-primary"><?= e($item['category']); ?></span>
                        <span class="text-xs font-bold text-muted"><?= e($item['location']); ?></span>
                    </div>
                    <h3 class="mt-3 font-heading text-xl font-bold"><?= e($item['title']); ?></h3>
                    <p class="mt-2 line-clamp-2 text-sm leading-6 text-muted"><?= e($item['caption']); ?></p>
                </div>
            </button>
        </article>
        <?php
    }
}
