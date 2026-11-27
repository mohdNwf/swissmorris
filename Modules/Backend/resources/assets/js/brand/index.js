$(document).ready(function() {
    let tableEl = $('#brand-table');
    let table = tableEl.DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: tableEl.data('url'),
            data: function (d) {
                d.status = $('#filter_status').val();
            }
        },
        order: [], // keep the server order (sort order, newest first)
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '5%' },
            { data: 'image', name: 'image', orderable: false, searchable: false, width: '10%' },
            { data: 'title', name: 'title', width: '25%' },
            { data: 'slug', name: 'slug', width: '20%' },
            { data: 'sort_order', name: 'sort_order', searchable: false, width: '10%' },
            { data: 'status', name: 'status', orderable: false, searchable: false, width: '15%' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '15%', className: 'text-center' }
        ],
        drawCallback: function () {
            initSortable();
        },
        dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center justify-content-start'l><'col-sm-12 col-md-6 d-flex align-items-center justify-content-end'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
        language: {
            searchPlaceholder: "Search brands...",
            search: ""
        }
    });

    // Status filter: applies on "Apply"; "Reset" shows only while a filter is active
    function checkFilters() {
        $('#clear-filters').toggleClass('d-none', $('#filter_status').val() === 'all');
    }

    $('#apply-filters').on('click', function () {
        table.ajax.reload();
        checkFilters();
    });

    $('#clear-filters').on('click', function () {
        $('#filter_status').val('all');
        table.ajax.reload();
        checkFilters();
    });

    // Drag-to-reorder saves the order of the rows on screen, so pause it while the
    // list is filtered, searched or sorted by a column — otherwise hidden / differently
    // ordered brands would get mixed-up positions
    function canSort() {
        return ($('#filter_status').val() || 'all') === 'all'
            && !table.search()
            && table.order().length === 0;
    }

    function initSortable() {
        const $tbody = tableEl.find('tbody');

        if (!canSort()) {
            if ($tbody.hasClass('ui-sortable')) {
                $tbody.sortable('destroy');
            }
            $tbody.find('tr').css('cursor', '');
            return;
        }

        $tbody.sortable({
            axis: 'y',
            helper: function (e, tr) {
                const $originals = tr.children();
                const $helper = tr.clone();
                $helper.children().each(function (index) {
                    $(this).width($originals.eq(index).width());
                });
                return $helper;
            },
            update: function () {
                const ids = [];
                $tbody.find('tr').each(function () {
                    const id = $(this).attr('id');
                    if (id) {
                        ids.push(id.replace('row_', ''));
                    }
                });

                $.ajax({
                    url: tableEl.data('sort-url'),
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: { ids: ids, start: table.page.info().start },
                    complete: function () {
                        // Refresh sort order values without leaving the current page
                        table.ajax.reload(null, false);
                    }
                });
            }
        });
    }
});
