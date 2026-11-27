"use strict";

// Home page CMS: hero slide repeater (add / remove / drag to reorder).
// Field names keep their index; PHP reads them in on-screen order, which becomes the slide order.
$(function () {
    const $container = $('#slideContainer');
    const template = document.getElementById('slideTemplate');
    const $add = $('#addSlide');
    const max = parseInt($add.data('max'), 10) || 10;

    function refresh() {
        const $slides = $container.children('.home-slide');
        $slides.each(function (i) { $(this).find('.home-slide__number').text(i + 1); });
        $('#slideEmpty').toggleClass('d-none', $slides.length > 0);
        $add.prop('disabled', $slides.length >= max);
    }

    $add.on('click', function () {
        if (!template || $container.children('.home-slide').length >= max) return;

        const index = parseInt($container.attr('data-next-index'), 10) || 0;
        const $slide = $(template.innerHTML.replace(/__INDEX__/g, index));
        $container.append($slide).attr('data-next-index', index + 1);
        refresh();
        $slide[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    $(document).on('click', '.btn-remove-slide', function () {
        const $slide = $(this).closest('.home-slide');
        const hasContent = $slide.find('input[name$="[existing_image]"]').val()
            || $slide.find('input[type="file"]').val()
            || $slide.find('input[type="text"], textarea').filter(function () { return this.value.trim() !== ''; }).length;

        if (hasContent && !confirm('Remove this slide? It is deleted when you save.')) return;
        $slide.remove();
        refresh();
    });

    if ($.fn.sortable) {
        $container.sortable({
            handle: '.home-slide__handle',
            axis: 'y',
            placeholder: 'border border-primary border-2 rounded-3 mb-3',
            forcePlaceholderSize: true,
            update: refresh,
        });
    }

    refresh();
});
