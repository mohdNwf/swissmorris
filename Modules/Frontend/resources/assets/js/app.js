import '../sass/app.scss';
import '../../../../../resources/js/bootstrap';

// Show the session flash toast (layouts/partials/toaster.blade.php)
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('flashToast');
    if (toastEl && window.bootstrap) {
        new window.bootstrap.Toast(toastEl).show();
    }
});

// Header: shadow once the page is scrolled
document.addEventListener('DOMContentLoaded', function () {
    const header = document.getElementById('siteHeader');
    if (!header) return;

    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
});
