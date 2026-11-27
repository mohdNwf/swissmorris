$(document).ready(function() {
    let tableEl = $('#blog-table');
    let table = tableEl.DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: tableEl.data('url'),
            data: function (d) {
                d.status = $('#filter_status').val();
                d.category_id = $('#filter_category_id').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '5%' },
            { data: 'thumbnail', name: 'thumbnail', orderable: false, searchable: false, width: '10%' },
            { data: 'title', name: 'title', width: '30%' },
            { data: 'category', name: 'category', orderable: false, searchable: false, width: '20%' },
            { data: 'status', name: 'status', orderable: false, searchable: false, width: '15%' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '20%', className: 'text-center' }
        ],
        dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center justify-content-start'l><'col-sm-12 col-md-6 d-flex align-items-center justify-content-end'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
        language: {
            searchPlaceholder: "Search blogs...",
            search: ""
        }
    });

    // Status + category filters: apply on "Apply"; "Reset" shows only while a filter is active
    function checkFilters() {
        const active = $('#filter_status').val() !== 'all' || $('#filter_category_id').val() !== 'all';
        $('#clear-filters').toggleClass('d-none', !active);
    }

    $('#apply-filters').on('click', function () {
        table.ajax.reload();
        checkFilters();
    });

    $('#clear-filters').on('click', function () {
        $('#filter_status').val('all');
        $('#filter_category_id').val('all');
        table.ajax.reload();
        checkFilters();
    });
});
