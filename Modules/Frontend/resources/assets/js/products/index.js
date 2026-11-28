// Watches listing: submit the filter form whenever a filter / sort changes.
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('productFilters');
    if (!form) return;

    const submit = () => {
        // Drop empty fields so the URL stays short (e.g. no "min=&max=&q=")
        form.querySelectorAll('input, select').forEach((el) => {
            if ((el.type === 'search' || el.type === 'number') && el.value.trim() === '') el.disabled = true;
        });
        document.body.classList.add('products-loading');
        form.submit();
    };

    document.querySelectorAll('.js-filter-input').forEach((el) => el.addEventListener('change', submit));

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        submit();
    });

    // Filter group +/− icon follows its collapse state
    form.querySelectorAll('.filter-group .collapse').forEach((panel) => {
        const icon = form.querySelector(`[data-bs-target="#${panel.id}"] .filter-group__icon`);
        if (!icon) return;
        panel.addEventListener('show.bs.collapse', () => icon.classList.replace('bi-plus-lg', 'bi-dash-lg'));
        panel.addEventListener('hide.bs.collapse', () => icon.classList.replace('bi-dash-lg', 'bi-plus-lg'));
    });
});
