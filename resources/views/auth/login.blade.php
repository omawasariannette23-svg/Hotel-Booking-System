<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | L'Arikabel Hotel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<div class="login-container">

    <!-- HOTEL PHOTO SECTION -->

    
<div class="hotel-section"
    style="background-image:
        linear-gradient(
            to top,
            rgba(12, 35, 53, 0.78),
            rgba(12, 35, 53, 0.05)
        ),
        url('{{ asset('images/login-cover.jfif') }}');">


        <div class="hotel-text">

            <h1>Welcome to Your Stay</h1>

            <p>
                At L'Arikabel Hotel, comfort, relaxation, and
                memorable experiences begin with the perfect reservation.
            </p>

        </div>

    </div>

    <!-- LOGIN FORM SECTION -->

    <div class="form-section">

        <div class="login-box">

            <!-- HOTEL HEADER -->

            <div class="hotel-header">

                <a href="{{ route('home') }}" class="hotel-logo">
                    L'Arikabel Hotel
                </a>

                <p class="hotel-tagline">
                    Comfort • Elegance • Hospitality
                </p>

            </div>

            <div class="hotel-icon">✦</div>

            <h2>Welcome Back</h2>

            <p class="subtitle">
                Please log in to access your account.
            </p>

            {{-- SUCCESS MESSAGE --}}

            @if (session('success'))
                <div class="message success-message">
                    {{ session('success') }}
                </div>
            @endif

            {{-- VALIDATION ERRORS --}}

            @if ($errors->any())
                <div class="message error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- LOGIN FORM --}}

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', this)"
                        >
                            Show
                        </button>

                    </div>
                </div>

                <button type="submit" class="login-button">
                    Login
                </button>

            </form>

            <p class="register-text">
                Don't have an account?
                <a href="{{ route('register') }}">Register here</a>
            </p>

            <a href="{{ route('home') }}" class="home-link">
                ← Back to Homepage
            </a>

        </div>

    </div>

</div>

<script>
    function togglePassword(inputId, button) {
        const passwordInput = document.getElementById(inputId);

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            button.textContent = 'Hide';
        } else {
            passwordInput.type = 'password';
            button.textContent = 'Show';
        }
    }
</script>

</body>
</html>
