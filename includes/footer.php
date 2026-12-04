<?php
require_once __DIR__ . '/../config/app.php';
$toastMessage = flash('success') ?? flash('error') ?? '';
?>
<footer class="mt-20 border-t border-black/10 bg-white/55">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 md:grid-cols-[1.2fr_0.8fr]">
        <div>
            <h2 class="font-heading text-2xl font-bold">RaffxyNest</h2>
            <p class="mt-2 max-w-xl text-sm leading-7 text-muted">A personal space for my web projects, ideas, and growth.</p>
            <p class="mt-3 max-w-xl text-sm leading-7 text-muted">Dibuat sebagai tempat buat ngumpulin project, eksperimen, dan karya visual gw.</p>
        </div>
        <div class="flex flex-wrap items-start gap-3 md:justify-end">
            <a class="footer-link" href="<?= url_path('index.php'); ?>">Home</a>
            <a class="footer-link" href="<?= url_path('projects.php'); ?>">Projects</a>
            <a class="footer-link" href="<?= url_path('visual-works.php'); ?>">Visual Works</a>
            <a class="footer-link" href="<?= url_path('index.php#contact'); ?>">Contact</a>
        </div>
    </div>
</footer>
<div id="toast" class="toast" role="status" aria-live="polite" data-message="<?= e($toastMessage); ?>"></div>
<script src="<?= asset_path('js/lightbox.js'); ?>"></script>
<script src="<?= asset_path('js/main.js'); ?>"></script>
</body>
</html>
