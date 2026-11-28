// Home page: new-arrivals scroll buttons + statistics count-up.
document.addEventListener('DOMContentLoaded', function () {
    // Scroll rows by one "page" of cards
    document.querySelectorAll('.home-scroll-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = document.querySelector(btn.dataset.scrollTarget);
            if (row) row.scrollBy({ left: row.clientWidth * 0.9 * parseInt(btn.dataset.dir, 10), behavior: 'smooth' });
        });
    });

    // Count up numbers like "25+" / "10,000" when they scroll into view
    const counters = document.querySelectorAll('[data-count-to]');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!counters.length || reduce || !('IntersectionObserver' in window)) return;

    const format = (value, decimals) => value.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });

    const run = (el) => {
        const target = parseFloat(el.dataset.countTo);
        const decimals = (el.dataset.countTo.split('.')[1] || '').length;
        const { prefix = '', suffix = '' } = el.dataset;
        const start = performance.now();
        const duration = 1600;

        const tick = (now) => {
            const t = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = prefix + format(target * eased, decimals) + suffix;
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                run(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach((el) => observer.observe(el));
});
