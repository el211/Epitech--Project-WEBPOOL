document.addEventListener('DOMContentLoaded', function () {

    var headers = document.querySelectorAll('.collapsible .card-header');
    headers.forEach(function (h) {
        h.addEventListener('click', function (e) {
            if (e.target.tagName == 'A') return;
            h.parentElement.classList.toggle('open');
        });
    });

    var burger = document.querySelector('.nav-toggle');
    var menu   = document.querySelector('.nav-links');
    if (burger && menu) {
        burger.addEventListener('click', function () {
            menu.classList.toggle('open');
        });
        menu.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                menu.classList.remove('open');
            });
        });
    }

    // animation des barres
    var bars = document.querySelectorAll('.skill-bar-fill');
    bars.forEach(function (b) {
        var pct = b.getAttribute('data-pct') || '0';
        b.style.width = '0%';
        setTimeout(function () { b.style.width = pct + '%'; }, 100);
    });

    var sections = document.querySelectorAll('main section[id], aside[id]');
    var navItems = document.querySelectorAll('.nav-links a');

    function onScroll() {
        var pos = window.scrollY + 100;
        sections.forEach(function (sec) {
            if (pos >= sec.offsetTop && pos < sec.offsetTop + sec.offsetHeight) {
                navItems.forEach(function (a) {
                    a.classList.toggle('active', a.getAttribute('href') == '#' + sec.id);
                });
            }
        });
    }
    window.addEventListener('scroll', onScroll);
    onScroll();
});
