$(function () {
    // Global Image Preview Modal trigger
    $(document).on('click', '.btn-view-image', function (e) {
        e.preventDefault();
        const src = $(this).attr('data-src') || $(this).data('src');
        const title = $(this).attr('data-title') || $(this).data('title') || 'Image Preview';

        if (!src || src === '#' || src.trim() === '') {
            if (window.showToast) {
                window.showToast('No image available to preview.', 'error');
            } else {
                alert('No image available to preview.');
            }
            return;
        }

        $('#globalImagePreviewModalLabel').html('<i class="bi bi-image me-2 text-primary"></i>' + title);
        $('#globalImagePreviewTarget').attr('src', src);

        const modalEl = document.getElementById('globalImagePreviewModal');
        if (modalEl) {
            const bootstrapObj = typeof bootstrap !== 'undefined' ? bootstrap : window.bootstrap;
            if (bootstrapObj && bootstrapObj.Modal) {
                const modal = bootstrapObj.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        }
    });

    // Auto-update button data-src when a new file is picked in any file input
    $(document).on('change', 'input[type="file"]', function () {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                const btn = $(this).closest('.input-group').find('.btn-view-image');
                reader.onload = function (e) {
                    if (btn.length) {
                        btn.attr('data-src', e.target.result);
                        btn.data('src', e.target.result);
                        btn.removeClass('d-none');
                    }
                };
                reader.readAsDataURL(file);
            }
        }
    });
});
