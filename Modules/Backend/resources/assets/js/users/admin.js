'use strict';

$(document).ready(function() {
    var $table = $('#admin-users-table');
    if ($table.length === 0) return;

    var tableUrl = $table.data('url');

    var table = $table.DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: tableUrl,
            data: function (d) {
                d.status = $('#filter_status').val();
                d.role = $('#filter_role').val();
                d.email = $('#filter_email').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '5%' },
            { data: 'user', name: 'user', width: '30%' },
            { data: 'email', name: 'email', width: '15%' },
            { data: 'role', name: 'role', orderable: false, width: '15%' },
            { data: 'status', name: 'status', orderable: false, searchable: false, width: '15%' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '20%', className: 'text-center' }
        ],
        dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center justify-content-start'l><'col-sm-12 col-md-6 d-flex align-items-center justify-content-end'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
        language: {
            searchPlaceholder: "Search admins...",
            search: ""
        }
     });

     function checkFilters() {
         var statusVal = $('#filter_status').val();
         var roleVal = $('#filter_role').val();
         var emailVal = $('#filter_email').val();

         if (statusVal !== 'all' || roleVal !== 'all' || emailVal !== '') {
             $('#clear-filters').removeClass('d-none');
         } else {
             $('#clear-filters').addClass('d-none');
         }
     }

     // Filters apply only when "Apply" is clicked (or Enter in a text field)
     $('#apply-filters').on('click', function() {
         table.ajax.reload();
         checkFilters();
     });

     $('#clear-filters').on('click', function() {
         $('#filter_status').val('all');
         $('#filter_role').val('all');
         $('#filter_email').val('');
         table.ajax.reload();
         $(this).addClass('d-none');
     });
});
