$(document).ready(function() {
    let tableEl = $('#testimonial-table');
    let table = tableEl.DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: tableEl.data('url'),
            data: function (d) {
                d.status = $('#filter_status').val();
                d.rating = $('#filter_rating').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '5%' },
            { data: 'customer', name: 'customer', orderable: false, width: '25%' },
            { data: 'rating', name: 'rating', width: '15%' },
            { data: 'feedback', name: 'feedback', width: '25%' },
            { data: 'status', name: 'status', orderable: false, searchable: false, width: '10%' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '20%', className: 'text-center' }
        ],
        dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center justify-content-start'l><'col-sm-12 col-md-6 d-flex align-items-center justify-content-end'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
        language: {
            searchPlaceholder: "Search testimonials...",
            search: ""
        }
    });

    // Status + rating filters: apply on "Apply"; "Reset" shows only while a filter is active
    function checkFilters() {
        const active = $('#filter_status').val() !== 'all' || $('#filter_rating').val() !== 'all';
        $('#clear-filters').toggleClass('d-none', !active);
    }

    $('#apply-filters').on('click', function () {
        table.ajax.reload();
        checkFilters();
    });

    $('#clear-filters').on('click', function () {
        $('#filter_status').val('all');
        $('#filter_rating').val('all');
        table.ajax.reload();
        checkFilters();
    });
});
