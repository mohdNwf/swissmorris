// Product detail gallery: thumbnails, prev / next, arrow keys, hover zoom.
document.addEventListener('DOMContentLoaded', function () {
    const gallery = document.getElementById('pdGallery');
    const main = document.getElementById('pdMainImage');
    if (!gallery || !main) return;

    const thumbs = Array.from(gallery.querySelectorAll('.pd-gallery__thumb'));
    let current = 0;

    const show = (index) => {
        if (!thumbs.length) return;
        current = (index + thumbs.length) % thumbs.length;
        const thumb = thumbs[current];

        main.classList.add('is-switching');
        setTimeout(() => {
            main.src = thumb.dataset.src;
            main.alt = thumb.dataset.alt;
            main.classList.remove('is-switching');
        }, 150);

        thumbs.forEach((t, i) => {
            t.classList.toggle('active', i === current);
            t.setAttribute('aria-selected', i === current ? 'true' : 'false');
        });
    };

    thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => show(i)));
    gallery.querySelectorAll('.pd-gallery__nav').forEach((btn) =>
        btn.addEventListener('click', () => show(current + parseInt(btn.dataset.dir, 10)))
    );

    gallery.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') show(current + 1);
        if (e.key === 'ArrowLeft') show(current - 1);
    });

    // Hover zoom (desktop pointers only)
    const frame = main.parentElement;
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        frame.addEventListener('mousemove', (e) => {
            const rect = frame.getBoundingClientRect();
            main.style.transformOrigin = `${((e.clientX - rect.left) / rect.width) * 100}% ${((e.clientY - rect.top) / rect.height) * 100}%`;
            frame.classList.add('is-zoomed');
        });
        frame.addEventListener('mouseleave', () => frame.classList.remove('is-zoomed'));
    }
});
