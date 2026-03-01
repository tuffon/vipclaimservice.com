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

    // Force two-line brand label: "VIP" + "Claim Service".
    var brandLink = document.querySelector('.site-branding .main-title a');
    if (brandLink) {
        var brandText = (brandLink.textContent || '').trim().replace(/\s+/g, ' ');
        if (/^vip claim service$/i.test(brandText)) {
            brandLink.innerHTML = '<span class="vip-brand-line">VIP</span><span class="vip-brand-line">Claim Service</span>';
        }
    }

    // Real consultation block above nav links (desktop).
    var navInner = document.querySelector('.main-navigation .inside-navigation');
    if (navInner && !navInner.querySelector('.vip-nav-consult')) {
        var consult = document.createElement('div');
        consult.className = 'vip-nav-consult';
        consult.innerHTML = '<span class="vip-nav-consult__label">Schedule a Consultation</span><span class="vip-nav-consult__phone">&#9742; 818-728-0900</span>';
        navInner.insertBefore(consult, navInner.firstChild);
    }
}());
