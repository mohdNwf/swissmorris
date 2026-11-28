"use strict";

import { initPhoneInput, nationalDigits } from '../../../../../../resources/js/phone-input';

$(function () {
    const $form = $('#contactForm');
    if (!$form.length || !$.fn.validate) return;

    const phoneInput = document.getElementById('contact_phone');
    const countryCodeInput = document.getElementById('contact_country_code');

    // ---------------------------------------------------------------------
    // Phone number with country code (shared intl-tel-input helper, same as My Profile).
    // strictMode caps typing at the selected country's length; the form is
    // validated by jQuery Validate below, so the helper's own check is off.
    // ---------------------------------------------------------------------
    const iti = initPhoneInput(phoneInput, countryCodeInput, {
        validateOnSubmit: false,
    });

    const syncCountryCode = function () {
        countryCodeInput.value = iti.getSelectedCountry()?.dialCode || '';
    };

    // Re-check the field after a country change
    phoneInput.addEventListener('countrychange', function () {
        if ($form.data('validator')) {
            $(this).removeClass('is-invalid');
            $form.validate().element(this);
        }
    });

    $.validator.addMethod('validPhone', function (value) {
        if (!value.trim()) return false;
        // Utils are bundled, so this is a real per-country check; null only as a safety fallback
        const valid = iti.isValidNumber();
        return valid === null ? /^\d{4,15}$/.test(value) : valid;
    }, 'Please enter a valid phone number');

    // ---------------------------------------------------------------------
    // Form validation
    // ---------------------------------------------------------------------
    $form.validate({
        rules: {
            name: { required: true, maxlength: 255 },
            email: { required: true, email: true, maxlength: 255 },
            phone: { required: true, validPhone: true },
            message: { maxlength: 2000 },
        },

        messages: {
            // One message per rule — a single string would be shown for every failed
            // rule, e.g. "Please enter your full name" for a name that is too long
            name: {
                required: 'Please enter your full name',
                maxlength: 'Full name must not exceed 255 characters',
            },
            email: {
                required: 'Please enter your email address',
                email: 'Please enter a valid email address',
                maxlength: 'Email must not exceed 255 characters',
            },
            phone: {
                required: 'Please enter your phone number',
                validPhone: 'Please enter a valid phone number',
            },
            message: 'Message must not exceed 2000 characters',
        },

        errorElement: 'div',
        errorClass: 'contact-error',

        highlight: function (element) {
            $(element).addClass('is-invalid');
        },

        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        },

        errorPlacement: function (error, element) {
            // Put the phone error below the whole intl-tel-input wrapper
            const $iti = element.closest('.iti');
            error.insertAfter($iti.length ? $iti : element);
        },

        submitHandler: function (form) {
            syncCountryCode();
            phoneInput.value = nationalDigits(iti, phoneInput);

            const $btn = $(form).find('button[type="submit"]');
            $btn.prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Sending...'
            );
            form.submit();
        },
    });
});
