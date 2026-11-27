"use strict";

// Image previews for file inputs are handled globally by image-preview.js.
$(function () {
    // Quick answers (FAQ) repeater
    const $container = $('#contactFaqContainer');
    const template = document.getElementById('contactFaqTemplate');

    // Lightweight Summernote for FAQ answers
    const initAnswerEditor = function ($scope) {
        $scope.find('textarea.faq-answer-editor').each(function () {
            const $textarea = $(this);
            if ($textarea.next('.note-editor').length) return; // already initialised

            $textarea.summernote({
                placeholder: 'Enter answer',
                height: 150,
                toolbar: [
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol']],
                    ['insert', ['link']],
                    ['view', ['codeview']]
                ]
            });
        });
    };

    initAnswerEditor($container);

    $('#addContactFaq').on('click', function () {
        if (!template) return;

        const index = parseInt($container.attr('data-next-index'), 10) || 0;
        const $item = $(template.innerHTML.replace(/__INDEX__/g, index));

        $container.append($item);
        $container.attr('data-next-index', index + 1);
        initAnswerEditor($item);
    });

    $(document).on('click', '.btn-remove-contact-faq', function () {
        const $item = $(this).closest('.contact-faq-item');

        if ($container.find('.contact-faq-item').length > 1) {
            $item.find('textarea.faq-answer-editor').summernote('destroy');
            $item.remove();
            return;
        }

        // Keep at least one (blank) row so the section can be re-filled
        $item.find('input[type="text"]').val('');
        $item.find('textarea.faq-answer-editor').summernote('reset');
    });
});
