import '../sass/app.scss';
import '../../../../../resources/js/bootstrap';

// Show the session flash toast (layouts/partials/toaster.blade.php)
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('flashToast');
    if (toastEl && window.bootstrap) {
        new window.bootstrap.Toast(toastEl).show();
    }
});
