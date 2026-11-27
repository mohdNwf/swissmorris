$(function () {
    // Live image preview when the pen icon triggers file select
    $('#image_input').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (event) {
                $('#preview_image').attr('src', event.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // Password visibility toggle
    $('.toggle-password').on('click', function () {
        const input = $(this).siblings('input');
        const icon = $(this).find('i');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });
});
