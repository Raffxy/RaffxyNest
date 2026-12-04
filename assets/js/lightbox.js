(function () {
    var lightbox;
    var media;
    var title;
    var meta;
    var caption;
    var lastFocused;

    function escapeHtml(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function buildLightbox() {
        if (lightbox) {
            return;
        }

        lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        lightbox.setAttribute('role', 'dialog');
        lightbox.setAttribute('aria-modal', 'true');
        lightbox.setAttribute('aria-label', 'Preview gambar');
        lightbox.innerHTML = [
            '<div class="lightbox-panel relative">',
            '  <button type="button" class="lightbox-close focus-ring" data-lightbox-close aria-label="Tutup preview">&times;</button>',
            '  <div class="lightbox-content">',
            '    <div class="lightbox-media"></div>',
            '    <div class="lightbox-copy">',
            '      <p class="text-xs font-black uppercase tracking-[0.14em] text-primary" data-lightbox-meta></p>',
            '      <h2 class="mt-2 font-heading text-2xl font-bold text-ink" data-lightbox-title></h2>',
            '      <p class="mt-2 text-sm leading-7 text-muted" data-lightbox-caption></p>',
            '    </div>',
            '  </div>',
            '</div>'
        ].join('');

        document.body.appendChild(lightbox);
        media = lightbox.querySelector('.lightbox-media');
        title = lightbox.querySelector('[data-lightbox-title]');
        meta = lightbox.querySelector('[data-lightbox-meta]');
        caption = lightbox.querySelector('[data-lightbox-caption]');

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox || event.target.closest('[data-lightbox-close]')) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && lightbox.classList.contains('is-open')) {
                closeLightbox();
            }
        });
    }

    function placeholderMarkup(itemTitle, itemCategory) {
        return [
            '<div class="branded-placeholder aspect-[16/10]">',
            '  <div class="placeholder-grid"></div>',
            '  <div class="placeholder-blob placeholder-blob-one"></div>',
            '  <div class="placeholder-blob placeholder-blob-two"></div>',
            '  <div class="relative z-10 flex h-full min-h-[18rem] flex-col justify-between p-6">',
            '    <span class="w-fit rounded-full bg-primary px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-white">' + escapeHtml(itemCategory || 'RaffxyNest') + '</span>',
            '    <div>',
            '      <p class="font-accent text-4xl text-coral">RaffxyNest</p>',
            '      <h3 class="mt-1 max-w-xl font-heading text-4xl font-bold leading-tight text-ink">' + escapeHtml(itemTitle || 'Preview Visual') + '</h3>',
            '      <p class="mt-3 text-sm font-semibold text-muted">Placeholder branded untuk V1. Aset asli bisa dipasang nanti.</p>',
            '    </div>',
            '  </div>',
            '</div>'
        ].join('');
    }

    function openLightbox(trigger) {
        buildLightbox();

        var src = trigger.getAttribute('data-lightbox-src');
        var itemTitle = trigger.getAttribute('data-lightbox-title') || 'Preview';
        var itemCaption = trigger.getAttribute('data-lightbox-caption') || '';
        var category = trigger.getAttribute('data-lightbox-category') || '';
        var location = trigger.getAttribute('data-lightbox-location') || '';
        var isPlaceholder = trigger.getAttribute('data-lightbox-placeholder') === 'true';

        lastFocused = document.activeElement;
        title.textContent = itemTitle;
        meta.textContent = [category, location].filter(Boolean).join(' / ');
        caption.textContent = itemCaption;

        if (src && !isPlaceholder) {
            media.innerHTML = '<img src="' + escapeHtml(src) + '" alt="' + escapeHtml(itemTitle) + '">';
        } else {
            media.innerHTML = placeholderMarkup(itemTitle, category);
        }

        lightbox.classList.add('is-open');
        document.body.style.overflow = 'hidden';

        var closeButton = lightbox.querySelector('[data-lightbox-close]');
        if (closeButton) {
            closeButton.focus();
        }
    }

    function closeLightbox() {
        if (!lightbox) {
            return;
        }

        lightbox.classList.remove('is-open');
        document.body.style.overflow = '';

        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var triggers = document.querySelectorAll('[data-lightbox]');

        if (!triggers.length) {
            return;
        }

        buildLightbox();
        triggers.forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                openLightbox(trigger);
            });
        });
    });
})();
