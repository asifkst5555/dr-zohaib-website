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

// Accessible tabs with optional playback: training journey and expertise explorer on the About page
Alpine.data('tabs', (count, autoplay = false) => ({
    i: 0,
    playing: false,
    timer: null,
    done: !autoplay,
    observer: null,
    init() {
        // Play once when the section comes into view; pause while it is off screen.
        // With reduced motion the stops still change, but the CSS drops all movement.
        if (!autoplay || !('IntersectionObserver' in window)) return;
        this.observer = new IntersectionObserver(([e]) => {
            if (e.isIntersecting) this.play();
            else this.stop();
        }, { threshold: 0.5 });
        this.observer.observe(this.$root.querySelector('.jr-map') ?? this.$root);
    },
    go(k, focus = false) {
        this.i = (k + count) % count;
        const tab = this.$root.querySelectorAll('[role="tab"]')[this.i];
        const list = tab.parentElement;
        if (focus) tab.focus({ preventScroll: true });
        // keep the active tab in view on phones without moving the page itself
        list.scrollTo({ left: tab.offsetLeft - (list.clientWidth - tab.offsetWidth) / 2, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    },
    pick(k, focus = false) {
        this.stop(true);
        this.go(k, focus);
    },
    play() {
        if (this.playing || this.done) return;
        this.playing = true;
        this.timer = setInterval(() => {
            this.go(this.i + 1);
            if (this.i === count - 1) this.stop(true);
        }, 3200);
    },
    // done = the visitor took over, or the journey reached the end: do not start again
    stop(done = false) {
        this.playing = false;
        this.done ||= done;
        clearInterval(this.timer);
    },
    destroy() {
        this.stop(true);
        this.observer?.disconnect();
    },
}));

// Soft light that follows the pointer across cards
document.addEventListener('pointermove', (e) => {
    const card = e.target.closest?.('.glow');
    if (!card) return;
    const r = card.getBoundingClientRect();
    card.style.setProperty('--mx', `${e.clientX - r.left}px`);
    card.style.setProperty('--my', `${e.clientY - r.top}px`);
}, { passive: true });

window.Alpine = Alpine;
Alpine.start();
