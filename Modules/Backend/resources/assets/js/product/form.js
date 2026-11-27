$(function () {
    // Searchable select boxes (brand + every specification)
    $('#product-form .ol-select2').each(function () {
        const $select = $(this);
        $select.select2({
            width: '100%',
            placeholder: $select.data('placeholder') || '',
            allowClear: !!$select.data('allow-clear') && !$select.prop('multiple'),
            closeOnSelect: !$select.prop('multiple'),
        });
    });

    // Fill the slug from the name until the admin edits the slug themselves
    const $slug = $('#slug');
    const toSlug = (v) => v.toString().toLowerCase().trim()
        .replace(/[^a-z0-9\s-]/g, '').replace(/[\s_-]+/g, '-').replace(/^-+|-+$/g, '');
    $slug.on('input', function () { $slug.data('touched', this.value !== '' ? '1' : ''); });
    $('#name').on('input', function () {
        if (!$slug.data('touched')) $slug.val(toSlug(this.value));
    });

    // Discount hint under the offer price
    const offerHint = function () {
        const price = parseFloat($('#price').val());
        const offer = parseFloat($('#offer_price').val());
        let text = '';
        if (price > 0 && offer >= 0 && !isNaN(offer)) {
            text = offer < price
                ? Math.round((1 - offer / price) * 100) + '% off'
                : 'Offer price must be lower than the price';
        }
        $('#offer_hint').text(text).toggleClass('text-danger', text.startsWith('Offer'));
    };
    $('#price, #offer_price').on('input', offerHint);
    offerHint();

    // Preview newly picked gallery images
    $('#gallery_images').on('change', function () {
        const $preview = $('#gallery_preview').empty();
        Array.from(this.files || []).forEach(function (file) {
            if (!file.type.startsWith('image/')) return;
            const url = URL.createObjectURL(file);
            $('<div class="product-gallery__item product-gallery__item--new"></div>')
                .append($('<img>').attr({ src: url, alt: file.name }).on('load', () => URL.revokeObjectURL(url)))
                .append('<span class="product-gallery__badge"><i class="bi bi-plus-circle"></i> New</span>')
                .appendTo($preview);
        });
    });
});
