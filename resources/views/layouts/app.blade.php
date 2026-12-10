<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', "L'Arikabel Hotel")</title>

    <!-- Google Fonts: Cormorant Garamond -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Vite CSS and JavaScript -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <!-- HEADER -->
    <header>
        <div class="header-content">
            <h1>L'Arikabel Hotel</h1>
        </div>
    </header>

    <!-- NAVIGATION -->
    <nav>
        <div class="nav-content">

            <!-- HOME -->
            <a href="{{ auth()->check() ? route(auth()->user()->role . '.dashboard') : route('home') }}">
                Home
            </a>

            <!-- ABOUT US -->
            <a href="{{ route('about') }}">
                About Us
            </a>

            <!-- ROOMS -->
            <a href="{{ url('/rooms') }}">
                Rooms
            </a>

            @auth

                <!-- MY ACCOUNT DROPDOWN -->
                <details class="account-menu">

                    <!-- ACCOUNT BUTTON -->
                    <summary class="account-button">

                        <svg class="account-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4.5 20a7.5 7.5 0 0 1 15 0" />

                        </svg>

                        My Account

                        <span class="dropdown-arrow">▼</span>

                    </summary>

                    <!-- DROPDOWN CONTENT -->
                    <div class="account-dropdown">

                        <!-- ACCOUNT INFORMATION -->
                        <div class="account-info">

                            <p class="account-name">
                                {{ auth()->user()->first_name }}
                                {{ auth()->user()->last_name }}
                            </p>

                            <p class="account-email">
                                {{ auth()->user()->email }}
                            </p>

                            <span class="account-role">
                                {{ auth()->user()->role }}
                            </span>

                        </div>

                        <!-- CHANGE PASSWORD -->
                        <a href="{{ route('account.password.edit') }}" class="change-password-link">

                            Change Password

                        </a>

                        <!-- LOGOUT -->
                        <form action="{{ route('logout') }}" method="POST" class="logout-form">

                            @csrf

                            <button type="submit" class="logout-button">
                                Logout
                            </button>

                        </form>

                    </div>

                </details>

            @endauth

        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="@yield('main-class')">

        <div class="page-container">
            @yield('content')
        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        &copy; {{ date('Y') }} L'Arikabel Hotel. All rights reserved.
    </footer>

</body>

</html>