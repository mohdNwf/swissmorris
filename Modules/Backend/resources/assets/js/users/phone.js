'use strict';

// Student create / edit: phone number with a country-code picker.
// The picked dial code (e.g. "91") goes into the hidden #country_code field.
import { initPhoneInput } from '../../../../../../resources/js/phone-input';

document.addEventListener('DOMContentLoaded', function () {
    initPhoneInput(
        document.getElementById('phone'),
        document.getElementById('country_code'),
        { validateOnSubmit: 'text-danger mt-1' }
    );
});
