<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>L'Arikabel Hotel | Home</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="home-page">

    <!-- NAVIGATION BAR -->

    <header class="navbar">

        <a href="{{ route('home') }}" class="hotel-logo">
            L'Arikabel Hotel
        </a>

        <nav class="nav-links">

            <a href="{{ route('home') }}">Home</a>

            <a href="{{ route('about') }}">About Us</a>

            <a href="{{ route('login') }}">Rooms</a>

            <a href="{{ route('login') }}">Login</a>

            <a href="{{ route('register') }}" class="register-link">
                Register
            </a>

        </nav>

    </header>

    <!-- HERO SECTION -->

    <<section class="hero" style="background-image:
        linear-gradient(
            to bottom,
            rgba(15, 35, 52, 0.25),
            rgba(15, 35, 52, 0.65)
        ),
        url('{{ asset("images/hotel-hero.jpg") }}');">

        <div class="hero-content">

            <p class="hero-subtitle">
                Welcome to L'Arikabel Hotel
            </p>

            <h1>
                Experience Comfort and Elegance
            </h1>

            <p class="hero-description">
                Discover a relaxing stay with comfortable rooms
                and thoughtful hospitality. Your next memorable
                experience begins here.
            </p>

            <a href="{{ route('login') }}" class="hero-button">
                EXPLORE OUR ROOMS
            </a>

        </div>

        </section>

        <!-- ABOUT SECTION -->

        <section class="about-section" id="about">

            <p class="section-subtitle">
                Discover L'Arikabel
            </p>

            <h2>A Stay Worth Remembering</h2>

            <p>
                Whether you're traveling for relaxation or a special occasion,
                L'Arikabel Hotel offers a welcoming place to rest, recharge,
                and enjoy your stay. Experience comfort, convenience, and
                thoughtful hospitality throughout your visit.
            </p>

        </section>

        <!-- FOOTER -->

        <footer class="footer" id="contact">

            <p>
                &copy; {{ date('Y') }} L'Arikabel Hotel.
                All Rights Reserved.
            </p>

        </footer>

</body>

</html>