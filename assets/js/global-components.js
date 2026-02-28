(function () {
    'use strict';
    var alertEl = document.querySelector('.vip-alert');
    if (!alertEl) return;
    var closeBtn = alertEl.querySelector('.vip-alert__close');
    if (!closeBtn) return;
    closeBtn.addEventListener('click', function () {
        alertEl.style.display = 'none';
    });
}());
