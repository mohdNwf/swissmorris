"use strict";

$(document).ready(function() {
    var $table = $('#roles-table');
    if ($table.length === 0) return;

    var tableUrl = $table.data('url');
    var placeholder = $table.data('search-placeholder') || 'Search...';

    $table.DataTable({
        processing: true,
        serverSide: true,
        ajax: tableUrl,
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '5%'},
            // Capitalised, escaped and limited to 50 characters on the server
            {data: 'name', name: 'name', width: '35%'},
            {data: 'permissions', name: 'permissions', width: '45%'},
            {data: 'options', name: 'options', orderable: false, searchable: false, width: '15%', className: 'text-center'},
        ],
        dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center justify-content-start'l><'col-sm-12 col-md-6 d-flex align-items-center justify-content-end'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
        language: {
            searchPlaceholder: placeholder,
            search: ""
        }
    });

    // Delete: shared confirm modal instead of the browser confirm().
    // The route is DELETE, so Confirm submits the row's form (CSRF + method spoofing).
    $(document).on('click', '.js-role-delete', function (e) {
        e.preventDefault();

        const form = $(this).closest('form')[0];
        if (!form) return;

        const tip = bootstrap.Tooltip.getInstance(this);
        if (tip) tip.hide();

        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('confirmModal'));
        modal.show();

        $('#confirmModalDeleteBtn').off('click').on('click', function (ev) {
            ev.preventDefault();
            $(this).off('click');
            modal.hide();
            form.submit();
        });
    });
});
