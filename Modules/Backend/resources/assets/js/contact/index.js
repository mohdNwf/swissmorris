$(function () {
    const filters = {
        date_from: '#date-from-filter',
        date_to: '#date-to-filter',
        has_read: '#read-filter',
        replied: '#replied-filter',
        user_type: '#user-type-filter',
        topic: '#topic-filter',
        email: '#email-filter',
        phone: '#phone-filter',
    };

    const table = $('#contacts-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: $('#contacts-table').data('url'),
            data: function (d) {
                $.each(filters, (key, sel) => { d[key] = $(sel).val(); });
            }
        },
        order: [[4, 'desc']],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '5%' },
            { data: 'name', name: 'name', width: '25%' },
            { data: 'email', name: 'email', orderable: false, width: '25%' },
            { data: 'subject', name: 'subject', orderable: false, width: '20%' },
            { data: 'date', name: 'date', searchable: false, width: '12%' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '13%', className: 'text-center' }
        ],
        dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center justify-content-start'l><'col-sm-12 col-md-6 d-flex align-items-center justify-content-end'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
        language: {
            searchPlaceholder: "Search name, email, topic...",
            search: ""
        }
    });

    // CSV export uses the same search + filters as the table
    function updateExportLink() {
        const params = new URLSearchParams({ search: table.search() });
        $.each(filters, (key, sel) => params.set(key, $(sel).val() || ''));
        $('#export-link').attr('href', $('#export-link').data('export-url') + '?' + params.toString());
    }

    function toggleResetButton() {
        const active = !!table.search() || Object.values(filters).some((sel) => !!$(sel).val());
        $('#clear-filters').toggleClass('d-none', !active);
    }

    table.on('search.dt', function () {
        updateExportLink();
        toggleResetButton();
    });

    // Date range: "To" can't be before "From" (and vice versa)
    $('#date-from-filter').on('change', function () { $('#date-to-filter').attr('min', this.value || null); });
    $('#date-to-filter').on('change', function () { $('#date-from-filter').attr('max', this.value || null); });

    $('#apply-filters').on('click', function () {
        table.draw();
        updateExportLink();
        toggleResetButton();
    });

    $('#clear-filters').on('click', function () {
        $.each(filters, (key, sel) => $(sel).val(''));
        $('#date-from-filter').attr('max', null);
        $('#date-to-filter').attr('min', null);
        table.search('').draw();
        updateExportLink();
        toggleResetButton();
    });

    updateExportLink();

    // Viewing an enquiry marks it read: redraw when its modal closes
    $('#ajaxModal').on('hidden.bs.modal', function () {
        if (window.refreshIndexNeeded) {
            window.refreshIndexNeeded = false;
            table.draw(false);
        }
    });

    // Reply form validation. The form arrives by AJAX, so set it up after each load.
    $(document).ajaxComplete(function () {
        const $form = $('#contactReplyForm');
        if (!$form.length || !$.fn.validate || $form.data('validator')) return;

        $form.validate({
            rules: {
                subject: { required: true, maxlength: 255, normalizer: $.trim },
                reply_message: { required: true, normalizer: $.trim }
            },
            messages: {
                subject: { required: 'Please enter a subject', maxlength: 'Subject cannot exceed 255 characters' },
                reply_message: { required: 'Please enter a response message' }
            },
            errorElement: 'div',
            errorClass: 'text-danger mt-1 fs-12px',
            errorPlacement: (error, element) => error.insertAfter(element)
        });
    });
});
