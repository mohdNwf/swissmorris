$(document).ready(function () {
    const tableEl = $('#product-table');
    const filters = ['#filter_status', '#filter_brand_id', '#filter_gender', '#filter_stock_status', '#filter_featured'];

    const table = tableEl.DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: tableEl.data('url'),
            data: function (d) {
                d.status = $('#filter_status').val();
                d.brand_id = $('#filter_brand_id').val();
                d.gender = $('#filter_gender').val();
                d.stock_status = $('#filter_stock_status').val();
                d.featured = $('#filter_featured').val();
            }
        },
        order: [[0, 'desc']],
        columns: [
            { data: 'id', name: 'id', width: '5%', render: (data, type, row) => type === 'display' ? row.DT_RowIndex : data, searchable: false },
            { data: 'thumbnail', name: 'thumbnail', orderable: false, searchable: false, width: '8%' },
            { data: 'name', name: 'name', width: '25%' },
            { data: 'brand', name: 'brand', width: '12%' },
            { data: 'gender', name: 'gender', searchable: false, width: '8%' },
            { data: 'price', name: 'price', searchable: false, width: '12%' },
            { data: 'stock_status', name: 'stock_status', searchable: false, width: '10%' },
            { data: 'status', name: 'status', orderable: false, searchable: false, width: '10%' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '10%', className: 'text-center' }
        ],
        dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center justify-content-start'l><'col-sm-12 col-md-6 d-flex align-items-center justify-content-end'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
        language: {
            searchPlaceholder: "Search name, reference, brand...",
            search: ""
        }
    });

    // Filters apply on "Apply"; "Reset" shows only while a filter is active
    function checkFilters() {
        const active = filters.some((sel) => ($(sel).val() || 'all') !== 'all');
        $('#clear-filters').toggleClass('d-none', !active);
    }

    $('#apply-filters').on('click', function () {
        table.ajax.reload();
        checkFilters();
    });

    $('#clear-filters').on('click', function () {
        filters.forEach((sel) => $(sel).val('all'));
        table.ajax.reload();
        checkFilters();
    });
});
