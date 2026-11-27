'use strict';

// Icon shows the current state: eye-slash = hidden, eye = visible
window.togglePasswordVisibility = function(fieldId, button) {
    var input = document.getElementById(fieldId);
    var icon = button.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    }
};
