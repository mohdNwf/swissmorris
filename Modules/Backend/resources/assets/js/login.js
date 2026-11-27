function togglePassword() {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('togglePasswordIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bi-eye-fill');
        icon.classList.add('bi-eye-slash-fill');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('bi-eye-slash-fill');
        icon.classList.add('bi-eye-fill');
    }
}

// Make togglePassword globally available so the inline onclick can find it
window.togglePassword = togglePassword;

document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const emailErrorDiv = document.getElementById('js-email-error');
    const passwordErrorDiv = document.getElementById('js-password-error');
    
    let hasError = false;

    // Reset errors
    emailErrorDiv.classList.add('d-none');
    passwordErrorDiv.classList.add('d-none');

    if (!email) {
        emailErrorDiv.textContent = 'Email address is required.';
        emailErrorDiv.classList.remove('d-none');
        hasError = true;
    } else if (!/\S+@\S+\.\S+/.test(email)) {
        emailErrorDiv.textContent = 'Please enter a valid email address.';
        emailErrorDiv.classList.remove('d-none');
        hasError = true;
    }
    
    if (!password) {
        passwordErrorDiv.textContent = 'Password is required.';
        passwordErrorDiv.classList.remove('d-none');
        hasError = true;
    }

    if (hasError) {
        e.preventDefault();
    }
});
