(function () {
    'use strict';

    /* Mobile navigation drawer */
    var body = document.body;
    var openBtn = document.getElementById('bar');
    var closeBtn = document.getElementById('close');
    var overlay = document.getElementById('nav-overlay');
    var navLinks = document.querySelectorAll('#navbar a');

    function openNav() {
        body.classList.add('nav-open');
    }

    function closeNav() {
        body.classList.remove('nav-open');
    }

    if (openBtn) openBtn.addEventListener('click', openNav);
    if (closeBtn) closeBtn.addEventListener('click', closeNav);
    if (overlay) overlay.addEventListener('click', closeNav);

    navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 860) closeNav();
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeNav();
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 860) closeNav();
    });

    /* Auto-dismiss flash messages */
    document.querySelectorAll('.toast').forEach(function (toast, index) {
        setTimeout(function () {
            toast.classList.add('hide');
            setTimeout(function () {
                toast.remove();
            }, 320);
        }, 4200 + index * 400);
    });

    /* Quantity steppers */
    document.querySelectorAll('.qty-stepper').forEach(function (stepper) {
        var input = stepper.querySelector('input');
        if (!input) return;

        stepper.querySelectorAll('button[data-step]').forEach(function (button) {
            button.addEventListener('click', function () {
                var step = parseInt(button.getAttribute('data-step'), 10) || 0;
                var min = parseInt(input.getAttribute('min'), 10) || 1;
                var max = parseInt(input.getAttribute('max'), 10) || 99;
                var value = (parseInt(input.value, 10) || min) + step;
                input.value = Math.min(max, Math.max(min, value));
            });
        });
    });

    /* Live price update when a cake size is chosen */
    var sizeSelect = document.getElementById('size');
    var priceEl = document.getElementById('productPrice');

    if (sizeSelect && priceEl) {
        sizeSelect.addEventListener('change', function () {
            var option = sizeSelect.options[sizeSelect.selectedIndex];
            var price = option.getAttribute('data-price');
            if (price) priceEl.textContent = price;
        });
    }
})();
