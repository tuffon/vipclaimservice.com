(function () {
    'use strict';

    var body = document.body;

    var alertEl = document.querySelector('.vip-alert');
    if (alertEl) {
        var closeBtn = alertEl.querySelector('.vip-alert__close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                alertEl.style.display = 'none';
            });
        }
    }

    // Home-only header transition (transparent at top -> solid on scroll).
    if (body.classList.contains('home')) {
        var updateHeaderState = function () {
            if (window.scrollY > 40) {
                body.classList.add('vip-header-scrolled');
            } else {
                body.classList.remove('vip-header-scrolled');
            }
        };

        updateHeaderState();
        window.addEventListener('scroll', updateHeaderState, { passive: true });
    }
}());
