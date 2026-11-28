import '../sass/app.scss';
import '../../../../../resources/js/bootstrap';

// Show the session flash toast (layouts/partials/toaster.blade.php)
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('flashToast');
    if (toastEl && window.bootstrap) {
        new window.bootstrap.Toast(toastEl).show();
    }
});

// Header: clear over the hero photo, solid once scrolled past it; "Call us" dropdown; mobile drawer
document.addEventListener('DOMContentLoaded', function () {
    const header = document.getElementById('siteHeader');
    if (!header) return;

    // On pages with a photo behind the header (body.has-hero) the bar stays clear until the
    // photo's bottom edge reaches the bar; elsewhere .is-scrolled just means "scrolled 80px".
    const bar = header.querySelector('.sm-header__bar');
    const hero = document.body.classList.contains('has-hero') ? document.querySelector('.home-hero, .hero-banner') : null;
    const update = () => {
        const scrolled = hero && bar
            ? hero.getBoundingClientRect().bottom <= bar.getBoundingClientRect().bottom
            : window.scrollY > 80;
        header.classList.toggle('is-scrolled', scrolled);
    };
    let ticking = false;
    const onScroll = () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => { update(); ticking = false; });
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    update();

    // ----- Call us dropdown (desktop button and mobile phone icon share one menu) -----
    const call = header.querySelector('[data-call]');
    if (call) {
        const menu = call.querySelector('.sm-call__menu');
        const toggles = call.querySelectorAll('[data-call-toggle]');
        let opener = null;

        const setOpen = (open, trigger = null) => {
            menu.hidden = !open;
            toggles.forEach((t) => t.setAttribute('aria-expanded', String(open && t === trigger)));
            if (open) {
                opener = trigger;
                menu.querySelector('a')?.focus({ preventScroll: true });
            }
        };
        const close = (returnFocus = false) => {
            if (menu.hidden) return;
            setOpen(false);
            if (returnFocus) opener?.focus();
        };

        toggles.forEach((t) => t.addEventListener('click', (e) => {
            e.stopPropagation();
            menu.hidden ? setOpen(true, t) : close();
        }));
        document.addEventListener('click', (e) => { if (!call.contains(e.target)) close(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(true); });
        menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => close()));
    }

    // ----- Mobile drawer -----
    const drawer = document.getElementById('mobileDrawer');
    const burger = header.querySelector('[data-drawer-open]');
    if (drawer && burger) {
        const openDrawer = () => {
            drawer.hidden = false;
            burger.setAttribute('aria-expanded', 'true');
            document.body.classList.add('sm-drawer-open');
            drawer.querySelector('[data-drawer-close]').focus();
        };
        const closeDrawer = () => {
            if (drawer.hidden) return;
            drawer.hidden = true;
            burger.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('sm-drawer-open');
            burger.focus();
        };

        burger.addEventListener('click', openDrawer);
        drawer.querySelector('[data-drawer-close]').addEventListener('click', closeDrawer);
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDrawer(); });
        // Close when going to desktop width, so the page is never left scroll-locked
        window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => { if (e.matches) closeDrawer(); });
    }
});
