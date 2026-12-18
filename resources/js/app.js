import Alpine from 'alpinejs';

// Reveal-on-scroll (subtle). Content is visible without JS; the class is only added when JS runs.
document.documentElement.classList.add('js');
const reveal = () => {
    const els = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        els.forEach((el) => el.classList.add('is-in'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) {
                e.target.classList.add('is-in');
                // once revealed, drop the stagger delay so hover effects respond instantly
                e.target.addEventListener('transitionend', () => {
                    e.target.style.removeProperty('--reveal-delay');
                    e.target.classList.add('revealed');
                }, { once: true });
                io.unobserve(e.target);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px' });
    // Stagger items that share a parent (cards in a grid fade in one after another)
    els.forEach((el) => {
        const siblings = [...el.parentElement.children].filter((s) => s.classList.contains('reveal'));
        const i = siblings.indexOf(el);
        if (siblings.length > 1 && i > 0) el.style.setProperty('--reveal-delay', `${Math.min(i, 6) * 0.08}s`);
        io.observe(el);
    });
};

// Reading progress bar
const progress = document.createElement('div');
progress.className = 'scroll-progress';
progress.setAttribute('aria-hidden', 'true');
const onProgress = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    progress.style.setProperty('--p', max > 0 ? (window.scrollY / max).toFixed(4) : 0);
};
window.addEventListener('scroll', onProgress, { passive: true });

// Sticky header shadow
const header = document.querySelector('[data-header]');
const onScroll = () => header && header.classList.toggle('is-scrolled', window.scrollY > 10);
window.addEventListener('scroll', onScroll, { passive: true });

document.addEventListener('DOMContentLoaded', () => {
    document.body.appendChild(progress);
    onProgress();
    reveal();
    onScroll();
});

window.Alpine = Alpine;
Alpine.start();
