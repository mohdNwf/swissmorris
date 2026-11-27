<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - {{ config('app.name') }}</title>
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite(['Modules/Backend/resources/assets/sass/login.scss', 'Modules/Backend/resources/assets/js/login.js'])
</head>

<body>

    <div class="login-wrapper">
        <!-- Left Side: Login Form -->
        <div class="login-form-container">
            <div class="login-brand">
                <span class="login-brand__mark"><i class="bi bi-smartwatch"></i></span>
            </div>

            <div class="login-form-inner">
                <h1 class="login-title">Welcome back</h1>

                <form action="{{ route('admin.login.post') }}" method="POST" id="adminLoginForm">
                    @csrf

                    <div class="login-field">
                        <label for="email" class="login-label">Email Address</label>
                        <div class="login-input">
                            <i class="bi bi-envelope login-input__icon"></i>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email') }}" placeholder="Enter Email Address" autofocus>
                        </div>
                        @error('email')
                            <div class="login-error">{{ $message }}</div>
                        @enderror
                        <div id="js-email-error" class="login-error d-none"></div>
                    </div>

                    <div class="login-field">
                        <label for="password" class="login-label">Password</label>
                        <div class="login-input">
                            <i class="bi bi-lock login-input__icon"></i>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Enter Password">
                            <button type="button" class="login-input__toggle" onclick="togglePassword()"
                                aria-label="Show or hide password">
                                <i class="bi bi-eye-fill" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        <div id="js-password-error" class="login-error d-none"></div>
                    </div>

                    <div class="login-remember form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    <button type="submit" class="btn login-submit w-100">
                        Log in <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

             
            </div>

            <div class="login-footer">&copy; {{ date('Y') }}</div>
        </div>

        <!-- Right Side: Dashboard visual -->
        <div class="login-illustration">
            <img src="{{ asset('assets/images/auth/admin-login.png') }}" alt="Admin dashboard preview">
        </div>
    </div>

</body>

</html>
