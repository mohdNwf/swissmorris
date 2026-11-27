// Shared phone + country-code picker (intl-tel-input) for the frontend and the admin.
//
// - strictMode: digits only, capped at the selected country's maximum length
// - the dial code (e.g. "91") is kept in a hidden field; the phone field holds the national digits
// - the libphonenumber utils are bundled in (not lazy-loaded): with lazy loading they only
//   arrive after window "load", and a save before that skipped validation + length limits
import intlTelInput from 'intl-tel-input/intlTelInputWithUtils';
import 'intl-tel-input/styles';

const DEFAULT_COUNTRY = 'in';
const COUNTRY_ORDER = ['in', 'ae', 'sa', 'us', 'gb'];

/**
 * @param {HTMLInputElement} phoneInput        the visible <input type="tel">
 * @param {HTMLInputElement} countryCodeInput  hidden input receiving the dial code
 * @param {object} [opts]
 * @param {string|false} [opts.validateOnSubmit] error class to show "invalid number" and block
 *        the submit; pass false when the page validates the field itself (e.g. jQuery Validate)
 * @param {boolean} [opts.clearOnCountryChange] empty the number when the country changes
 * @returns {import('intl-tel-input').Iti|null}
 */
export function initPhoneInput(phoneInput, countryCodeInput, opts = {}) {
    if (!phoneInput || !countryCodeInput) return null;

    const { validateOnSubmit = 'text-danger mt-1', clearOnCountryChange = false } = opts;

    const iti = intlTelInput(phoneInput, {
        initialCountry: DEFAULT_COUNTRY,
        countryOrder: COUNTRY_ORDER,
        separateDialCode: true,
        strictMode: true,
        formatAsYouType: false,
    });

    const wrapper = phoneInput.closest('.iti');

    // The plugin sets the input's padding-left inline to make room for the flag + dial code.
    // Some pages force input padding with !important, so expose it as a CSS variable
    // (--phone-input-padding on .iti) that their styles can use instead.
    const syncPadding = function () {
        if (wrapper && phoneInput.style.paddingLeft) {
            wrapper.style.setProperty('--phone-input-padding', phoneInput.style.paddingLeft);
        }
    };
    new MutationObserver(syncPadding).observe(phoneInput, { attributes: true, attributeFilter: ['style'] });

    const syncCountryCode = function () {
        countryCodeInput.value = iti.getSelectedCountry()?.dialCode || '';
    };

    // Restore the saved / old() number. Older numbers saved as "+91 98…" are parsed too.
    const saved = phoneInput.value.trim();
    if (saved.startsWith('+')) {
        iti.setNumber(saved);
    } else if (saved && countryCodeInput.value) {
        iti.setNumber('+' + countryCodeInput.value + saved.replace(/\D/g, ''));
    }
    syncCountryCode();
    syncPadding();

    // setNumber() shows the national format ("098765 43210"); keep the field as plain digits
    const normalise = function () {
        if (phoneInput.value.trim()) phoneInput.value = nationalDigits(iti, phoneInput);
    };
    normalise();
    iti.promise.then(normalise).catch(() => {});

    phoneInput.addEventListener('countrychange', function () {
        if (clearOnCountryChange) phoneInput.value = '';
        syncCountryCode();
        clearError();
    });

    // ---- optional: block submit when the number isn't valid for the country ----
    let errorEl = null;

    function clearError() {
        phoneInput.classList.remove('is-invalid');
        if (errorEl) errorEl.remove();
        errorEl = null;
    }

    function showError(message) {
        clearError();
        phoneInput.classList.add('is-invalid');
        errorEl = document.createElement('div');
        errorEl.className = validateOnSubmit;
        errorEl.setAttribute('role', 'alert');
        errorEl.textContent = message;
        (wrapper || phoneInput).insertAdjacentElement('afterend', errorEl);
    }

    phoneInput.addEventListener('input', clearError);

    if (phoneInput.form) {
        phoneInput.form.addEventListener('submit', function (e) {
            syncCountryCode();

            if (validateOnSubmit && phoneInput.value.trim() && iti.isValidNumber() === false) {
                e.preventDefault();
                e.stopImmediatePropagation();
                showError('Please enter a valid phone number for the selected country.');
                phoneInput.focus();
                return;
            }

            normalise();
        });
    }

    return iti;
}

/**
 * The number as national digits only, e.g. "9876543210" (UK "07400 123456" → "7400123456").
 * Falls back to stripping non-digits while the utils are still loading.
 */
export function nationalDigits(iti, phoneInput) {
    const dialCode = iti.getSelectedCountry()?.dialCode || '';
    const e164 = iti.getNumber();

    if (e164 && dialCode && e164.startsWith('+' + dialCode)) {
        return e164.slice(dialCode.length + 1).replace(/\D/g, '');
    }

    return phoneInput.value.replace(/\D/g, '');
}

export { intlTelInput };
