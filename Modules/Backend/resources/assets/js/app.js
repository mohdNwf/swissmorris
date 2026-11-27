import '../sass/app.scss'
import '../../../../../resources/js/bootstrap';
import './image-preview.js';

$(function () {
    // Global DataTable Defaults
    if ($.fn.dataTable) {
        $.extend(true, $.fn.dataTable.defaults, {
            language: {
                search: "Search:",
                searchPlaceholder: "Search..."
            }
        });
    }
    // Global Form Double Submit Prevention Handler
    $(document).on('submit', 'form', function () {
        var form = $(this);
        // Do not intercept if it is ajaxForm (which has its own logic)
        if (form.hasClass('ajaxForm') || form.attr('data-ajax') === 'true') {
            return;
        }
        var submitBtn = form.find('button[type="submit"], input[type="submit"]');
        if (submitBtn.length > 0) {
            submitBtn.prop('disabled', true);
            var isInput = submitBtn.is('input');
            var loadingHtml = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Submitting...';
            if (isInput) {
                submitBtn.val('Submitting...');
            } else {
                submitBtn.html(loadingHtml);
            }
        }
    });

    // Summernote Editor initialization (full toolbar with all options)
    if ($('.summernote').length > 0 || $('.text_editor').length > 0) {
        $('.summernote, .text_editor').each(function () {
          $(this).summernote({
            // Use the textarea's own "Enter ..." placeholder when it has one
            placeholder: $(this).attr('placeholder') || 'Enter content here...',
            tabsize: 2,
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize', 'fontsizeunit']],
                ['color', ['color', 'forecolor', 'backcolor']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['insert', ['picture', 'link', 'unlink', 'video', 'table', 'hr']],
                ['view', ['fullscreen', 'codeview', 'undo', 'redo', 'help']]
            ]
          });
        });
    }

    // Field errors go below the field. Inside a Bootstrap .input-group (e.g. file input +
    // "View" button) they go after the whole group, otherwise the group's flex row breaks.
    function fieldErrorAnchor($input) {
        const $group = $input.closest('.input-group');
        return $group.length ? $group : $input;
    }

    function showFieldError($input, message) {
        $input.addClass('is-invalid');
        fieldErrorAnchor($input).after('<div class="text-danger validation-error" style="font-size: 12px; margin-top: 4px;">' + message + '</div>');
    }

    function clearFieldError($input) {
        $input.removeClass('is-invalid');
        $input.siblings('.validation-error').remove();
        fieldErrorAnchor($input).next('.validation-error').remove();
    }

    // Image Preview listener
    // Upload fields carry their own server limits (data-allowed / data-max-kb, set by
    // components/upload-field.blade.php); older .image-upload inputs fall back to the defaults.
    $(document).on('change', '.image-upload, .upload-field__input[data-allowed]', function (e) {
        e.preventDefault();
        const img_type = $(this).attr('id');
        const file = this.files[0];

        clearFieldError($(this));

        if (file) {
            const allowed = $(this).attr('data-allowed');
            const allowedExtensions = allowed ? allowed.split(',') : ['jpg', 'jpeg', 'png', 'svg', 'webp'];
            const fileExtension = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(fileExtension)) {
                showFieldError($(this), 'Invalid file format. Allowed file types: ' + allowedExtensions.join(', ').toUpperCase() + '.');
                this.value = ''; // Reset input
                $('#preview_' + img_type).addClass('d-none').attr('src', '');
                $('#preview_container_' + img_type).addClass('d-none');
                return;
            }

            const maxKb = parseInt($(this).attr('data-max-kb'), 10) || 2048;
            const maxMb = Math.round(maxKb / 1024 * 10) / 10;

            if (file.size > maxKb * 1024) {
                showFieldError($(this), 'The uploaded file is too large. Please upload an image smaller than ' + maxMb + 'MB.');
                this.value = ''; // Reset input
                $('#preview_' + img_type).addClass('d-none').attr('src', '');
                $('#preview_container_' + img_type).addClass('d-none');
                return;
            }
            
            const x = URL.createObjectURL(file);
            $('#preview_' + img_type).attr('src', x).removeClass('d-none');
            $('#preview_container_' + img_type).removeClass('d-none');
        }
    });

    // System Video File Size Validation (Max 50MB) and Live Preview
    $(document).on('change', 'input[name="system_video_file"]', function () {
        const file = this.files[0];
        if (file) {
            const maxSize = 50 * 1024 * 1024; // 50 MB
            if (file.size > maxSize) {
                window.showToast('The video file size exceeds the 50MB limit.', 'error');
                this.value = ''; // Reset input
                $('#video_preview_container').addClass('d-none');
                $('#preview_system_video').attr('src', '');
            } else {
                const url = URL.createObjectURL(file);
                $('#preview_system_video').attr('src', url);
                $('#video_preview_container').removeClass('d-none');
            }
        }
    });

    // Dynamic FAQ Functions
    window.appendFaq = function () {
        const blankFaqField = $('#blank_faq_field');
        if (blankFaqField.length > 0) {
            const newFaq = blankFaqField.children().clone();
            newFaq.find('input, textarea').removeAttr('disabled');
            $('#faq_container').append(newFaq);
        }
    };

    window.removeFaq = function (button) {
        const faqContainer = $('#faq_container');
        if (faqContainer.length > 0) {
            const faqItem = $(button).closest('.faq-item');
            if (faqContainer.find('.faq-item').length > 1) {
                faqItem.remove();
            } else {
                faqItem.find('input, textarea').val('');
            }
        }
    };

    // Global Toast Notification Helper
    window.showToast = function (message, type = 'success') {
        $('.toast-container').remove();

        var isSuccess = type === 'success';
        var bgColor = isSuccess ? 'rgba(15, 118, 110, 0.95)' : 'rgba(220, 38, 38, 0.95)';
        var iconClass = isSuccess ? 'bi-check-lg' : 'bi-exclamation-lg';
        var title = isSuccess ? 'Success' : 'Error';

        var toastHtml = `
        <div class="toast-container position-fixed top-0 end-0 p-4" style="z-index: 9999;">
            <div id="dynamicToast" class="toast show align-items-center text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000" style="border-radius: 12px; backdrop-filter: blur(8px); background-color: ${bgColor} !important;">
                <div class="d-flex py-2">
                    <div class="toast-body d-flex align-items-center gap-3">
                        <div class="bg-white rounded-circle p-1 d-inline-flex text-${isSuccess ? 'success' : 'danger'}" style="color: ${isSuccess ? 'var(--admin-primary) !important' : '#dc2626 !important'}">
                            <i class="bi ${iconClass} fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="font-size: 14px;">${title}</div>
                            <div style="font-size: 13px; opacity: 0.9;">${message}</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>`;

        $('body').append(toastHtml);
        var toastEl = document.getElementById('dynamicToast');
        if (toastEl) {
            try {
                var bootstrapObj = typeof bootstrap !== 'undefined' ? bootstrap : window.bootstrap;
                if (bootstrapObj && bootstrapObj.Toast) {
                    var toast = new bootstrapObj.Toast(toastEl);
                    toast.show();
                } else {
                    throw new Error('Bootstrap Toast not available');
                }
            } catch (e) {
                console.warn('Bootstrap Toast failed to initialize, using fallback: ', e);
                setTimeout(function () {
                    $('#dynamicToast').fadeOut(400, function () {
                        $('.toast-container').remove();
                    });
                }, 4000);
            }
        }
    };

    // Global Action To Helper (AJAX)
    window.actionTo = function (url) {
        $.get(url, function(response) {
            if(response.success) {
                window.showToast(response.success, 'success');
            } else if(response.error) {
                window.showToast(response.error, 'error');
            }
        }).fail(function() {
            window.showToast('An error occurred. Please try again.', 'error');
        });
    };

    // Global AJAX Modal Helper
    window.ajaxModal = function (url, header, sizeClass = 'modal-lg') {
        $('#ajaxModalLabel').text(header);

        var dialog = $('#ajaxModal .modal-dialog');
        dialog.removeClass('modal-sm modal-lg modal-xl');
        if (sizeClass) {
            dialog.addClass(sizeClass);
        }

        $('#ajaxModalBody').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `);

        var modalEl = document.getElementById('ajaxModal');
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();

        $.ajax({
            url: url,
            success: function (response) {
                $('#ajaxModalBody').html(response);

                // Re-initialize select2 if any in the modal
                if ($('#ajaxModalBody [data-toggle="select2"]').length > 0) {
                    $('#ajaxModalBody [data-toggle="select2"]').select2({
                        dropdownParent: $('#ajaxModal'),
                        width: '100%'
                    });
                }

                // Re-initialize summernote/editors if any in the modal
                if ($('#ajaxModalBody .summernote, #ajaxModalBody .text_editor').length > 0) {
                    $('#ajaxModalBody .summernote, #ajaxModalBody .text_editor').summernote({
                        placeholder: 'Enter content here...',
                        tabsize: 2,
                        height: 200,
                        toolbar: [
                            ['style', ['style']],
                            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                            ['fontname', ['fontname']],
                            ['fontsize', ['fontsize', 'fontsizeunit']],
                            ['color', ['color', 'forecolor', 'backcolor']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['height', ['height']],
                            ['insert', ['picture', 'link', 'unlink', 'video', 'table', 'hr']],
                            ['view', ['fullscreen', 'codeview', 'undo', 'redo', 'help']]
                        ]
                    });
                }
            },
            error: function () {
                $('#ajaxModalBody').html('<div class="alert alert-danger m-3">Failed to load content. Please try again.</div>');
            }
        });
    };

    // Global Confirm Modal Helper
    window.confirmModal = function (deleteUrl) {
        $('#confirmModalDeleteBtn').off('click');
        $('#confirmModalDeleteBtn').attr('href', deleteUrl);
        var modalEl = document.getElementById('confirmModal');
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    };

    // Global AJAX Form Handler
    $(document).on('submit', 'form.ajaxForm', function (e) {
        e.preventDefault();

        var form = $(this);
        var url = form.attr('action');
        var method = form.attr('method') || 'POST';
        var formData = new FormData(this);

        var submitBtn = form.find('button[type="submit"]');
        var originalBtnText = submitBtn.html();
        submitBtn.prop('disabled', true).html('Saving...');

        form.find('.validation-error').remove();
        form.find('.is-invalid').removeClass('is-invalid');

        $.ajax({
            url: url,
            type: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                submitBtn.prop('disabled', false).html(originalBtnText);

                if (response.validationError) {
                    $.each(response.validationError, function (field, messages) {
                        var input = form.find('[name="' + field + '"], [name="' + field + '[]"]');
                        showFieldError(input, messages[0]);
                    });
                } else if (response.success) {
                    window.showToast(response.success, 'success');
                    if (response.functionCall) {
                        eval(response.functionCall);
                    }
                    if (form.hasClass('reload')) {
                        setTimeout(function () {
                            window.location.reload();
                        }, 1000);
                    } else if (response.redirect) {
                        setTimeout(function () {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                } else if (response.error) {
                    window.showToast(response.error, 'error');
                }
            },
            error: function (xhr) {
                submitBtn.prop('disabled', false).html(originalBtnText);

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (field, messages) {
                        var input = form.find('[name="' + field + '"], [name="' + field + '[]"]');
                        showFieldError(input, messages[0]);
                    });
                } else {
                    window.showToast('An error occurred. Please try again.', 'error');
                }
            }
        });
    });
});
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminShell = document.querySelector('.admin-shell');

    if (localStorage.getItem('sidebar-collapsed') === 'true') {
        adminShell.classList.add('sidebar-collapsed');
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            adminShell.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar-collapsed', adminShell.classList.contains('sidebar-collapsed'));
        });
    }

    // Auto-expand sidebar if a dropdown menu item is clicked while shrunk
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle-btn');
    dropdownToggles.forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (adminShell.classList.contains('sidebar-collapsed')) {
                e.preventDefault();
                e.stopPropagation();
                adminShell.classList.remove('sidebar-collapsed');
                localStorage.setItem('sidebar-collapsed', 'false');

                const targetId = this.getAttribute('data-bs-target');
                const collapseEl = document.querySelector(targetId);
                if (collapseEl) {
                    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapseEl);
                    bsCollapse.show();
                }
            }
        });
    });
});

// --------------------------------------------------------------------------
// Bootstrap tooltips for every [data-bs-toggle="tooltip"] in the admin.
// Delegated from <body>, so rows that DataTables loads later by AJAX work
// too. Open tooltips are hidden on click / table redraw so none get stuck.
// --------------------------------------------------------------------------
(function initAdminTooltips() {
    const start = () => {
        if (!window.bootstrap || !window.bootstrap.Tooltip) return;

        new window.bootstrap.Tooltip(document.body, {
            selector: '[data-bs-toggle="tooltip"]',
            trigger: 'hover focus',
            container: 'body',
        });

        const hideAll = () => {
            document.querySelectorAll('.tooltip').forEach((tip) => tip.remove());
        };

        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-bs-toggle="tooltip"]')) hideAll();
        });

        if (window.jQuery) {
            window.jQuery(document).on('draw.dt', hideAll);
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();

// --------------------------------------------------------------------------
// Filter dropdowns (#filterDropdown on the list pages). Filters are applied
// with the "Apply" button (#apply-filters); the dropdown then closes once the
// filtered results are shown.
//  - Apply / Reset Filters -> close after the table redraws
//  - Enter in a text field -> same as clicking Apply
// --------------------------------------------------------------------------
(function initFilterDropdownAutoClose() {
    const MENU = '[aria-labelledby="filterDropdown"]';

    const hideFilter = () => {
        const toggle = document.getElementById('filterDropdown');
        if (toggle && window.bootstrap && window.bootstrap.Dropdown) {
            window.bootstrap.Dropdown.getOrCreateInstance(toggle).hide();
        }
    };

    const hideAfterResults = () => {
        const $ = window.jQuery;
        const hasTable = $ && $.fn && $.fn.dataTable && $.fn.dataTable.tables().length > 0;

        if (!hasTable) {
            hideFilter();
            return;
        }

        // Close when the reloaded table has drawn; fallback in case it never fires
        const timer = setTimeout(hideFilter, 1500);
        $(document).one('draw.dt', () => {
            clearTimeout(timer);
            hideFilter();
        });
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.target.closest(MENU) && e.target.matches('input[type="text"], input[type="search"], input[type="email"], input:not([type])')) {
            e.preventDefault();
            const apply = e.target.closest(MENU).querySelector('#apply-filters');
            if (apply) apply.click();
        }
    });

    document.addEventListener('click', (e) => {
        if (e.target.closest(MENU + ' #apply-filters, ' + MENU + ' #clear-filters')) {
            hideAfterResults();
        }
    });
})();

// Drag & drop upload field (views/components/upload-field.blade.php).
// Registered after the .image-upload check above, so a rejected file is already cleared here.
$(function () {
    // Picked file: show its name, toggle the trash button.
    $(document).on('change', '.upload-field__input', function () {
        const $field = $(this).closest('.upload-field');
        const $name = $field.find('.upload-field__name');
        const file = this.files && this.files[0];

        $name.text(file ? file.name : ($name.data('current') || $name.data('empty')));
        $field.toggleClass('has-file', !!file || !!$name.data('current'));
        $field.find('.upload-field__remove').toggleClass('d-none', !file);
    });

    // Drop zone is a <label>, so clicks open the picker natively; drops are handled here.
    $(document).on('dragenter dragover', '.upload-field__drop', function (e) {
        e.preventDefault();
        $(this).closest('.upload-field').addClass('is-dragover');
    });

    $(document).on('dragleave', '.upload-field__drop', function (e) {
        if (!this.contains(e.relatedTarget)) {
            $(this).closest('.upload-field').removeClass('is-dragover');
        }
    });

    $(document).on('drop', '.upload-field__drop', function (e) {
        e.preventDefault();
        const $field = $(this).closest('.upload-field').removeClass('is-dragover');
        const files = e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files;
        if (!files || !files.length) return;

        const input = $field.find('.upload-field__input')[0];
        const dt = new DataTransfer();
        dt.items.add(files[0]);
        input.files = dt.files;
        // Native event so every existing listener (jQuery, inline onchange) runs as on a normal pick.
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    // Trash: drop the newly picked file and go back to the stored image (edit) or empty (create).
    $(document).on('click', '.upload-field__remove', function () {
        const $field = $(this).closest('.upload-field');
        const hasStored = !!$field.find('.upload-field__name').data('current');
        const $view = $field.find('.btn-view-image');
        const original = hasStored ? $view.attr('data-original') : '';
        const input = $field.find('.upload-field__input').removeClass('is-invalid')[0];

        input.value = '';
        input.dispatchEvent(new Event('change', { bubbles: true }));
        $field.find('.file-size-error').remove();
        $field.next('.validation-error').remove();
        $view.attr('data-src', original).data('src', original).toggleClass('d-none', !hasStored);
    });
});
