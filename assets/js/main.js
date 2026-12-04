(function () {
    function showToast(message) {
        var toast = document.getElementById('toast');

        if (!toast) {
            return;
        }

        toast.textContent = message;
        toast.classList.add('is-visible');

        window.clearTimeout(showToast.timer);
        showToast.timer = window.setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 3600);
    }

    function initMobileMenu() {
        var toggle = document.querySelector('.mobile-menu-toggle');
        var menu = document.querySelector('.mobile-menu');

        if (!toggle || !menu) {
            return;
        }

        toggle.addEventListener('click', function () {
            var isOpen = !menu.classList.contains('hidden');
            menu.classList.toggle('hidden', isOpen);
            toggle.setAttribute('aria-expanded', String(!isOpen));
        });

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                menu.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    function initReveal() {
        var items = document.querySelectorAll('.reveal-up');

        if (!items.length) {
            return;
        }

        if (!('IntersectionObserver' in window)) {
            items.forEach(function (item) {
                item.classList.add('is-visible');
            });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        items.forEach(function (item) {
            observer.observe(item);
        });
    }

    function initFilters() {
        var filterGroup = document.querySelector('[data-filter-group]');
        var cards = document.querySelectorAll('[data-gallery-grid] .visual-card');

        if (!filterGroup || !cards.length) {
            return;
        }

        filterGroup.addEventListener('click', function (event) {
            var button = event.target.closest('[data-filter]');

            if (!button) {
                return;
            }

            var selected = button.getAttribute('data-filter');
            filterGroup.querySelectorAll('[data-filter]').forEach(function (item) {
                item.classList.toggle('is-active', item === button);
            });

            cards.forEach(function (card) {
                var category = card.getAttribute('data-category');
                var isVisible = selected === 'Semua' || selected === category;
                card.classList.toggle('is-hidden', !isVisible);
            });
        });
    }

    function initContactForm() {
        var form = document.querySelector('.contact-form');

        if (!form) {
            return;
        }

        form.addEventListener('submit', function (event) {
            var name = form.querySelector('[name="name"]');
            var email = form.querySelector('[name="email"]');
            var message = form.querySelector('[name="message"]');
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!name.value.trim() || !email.value.trim() || !message.value.trim()) {
                event.preventDefault();
                showToast('Lengkapi nama, email, dan pesan dulu ya.');
                return;
            }

            if (!emailPattern.test(email.value.trim())) {
                event.preventDefault();
                showToast('Format email belum pas. Coba cek lagi.');
                return;
            }

            if (!form.hasAttribute('data-server-submit')) {
                event.preventDefault();
                form.reset();
                showToast('Pesan berhasil disiapkan. Fitur kirim pesan akan diaktifkan di versi berikutnya.');
            }
        });
    }

    function initServerToast() {
        var toast = document.getElementById('toast');

        if (toast && toast.dataset.message) {
            showToast(toast.dataset.message);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        initMobileMenu();
        initReveal();
        initFilters();
        initContactForm();
        initServerToast();
    });
})();
