@extends('layouts.app')

@section('title', "About Us | L'Arikabel Hotel")

@section('content')

<div class="about-page">

    <!-- HERO SECTION -->
    <section class="about-hero"
        style="background-image:
            linear-gradient(
                rgba(15, 43, 63, 0.88),
                rgba(15, 43, 63, 0.88)
            ),
            url('{{ asset("images/hotel-hero.jpg") }}');">

        <h1>About L'Arikabel Hotel</h1>
        <p>COMFORT • ELEGANCE • HOSPITALITY</p>
    </section>

    <!-- OUR STORY -->
    <section class="about-container">
        <div class="story-section">

            <div class="story-text">
                <div class="section-label">Discover Our Story</div>

                <h2 class="section-title">
                    A Place Where Comfort Meets Elegance
                </h2>

                <p>
                    L'Arikabel Hotel was envisioned as a welcoming retreat
                    for travelers seeking comfort, relaxation, and a
                    memorable accommodation experience.
                </p>

                <p>
                    Inspired by timeless elegance and genuine hospitality,
                    our hotel brings together thoughtfully designed spaces
                    and convenient services to make every guest feel at home.
                </p>

                <p>
                    We believe that every stay should be more than just
                    a place to rest. It should be an experience built
                    around comfort, convenience, and thoughtful service.
                </p>
            </div>

            <div>
                <img src="{{ asset('images/hotel-hero.jpg') }}"
                     alt="L'Arikabel Hotel">
            </div>

        </div>
    </section>

    <!-- MISSION AND VISION -->
    <section class="mission-vision">
        <div class="about-container">

            <div class="mission-grid">

                <div class="mission-card">
                    <h3>Our Mission</h3>

                    <p>
                        To provide guests with comfortable accommodations,
                        convenient booking experiences, and attentive
                        hospitality while creating a welcoming environment
                        for every stay.
                    </p>
                </div>

                <div class="mission-card">
                    <h3>Our Vision</h3>

                    <p>
                        To become a trusted hospitality destination known
                        for its elegance, quality service, and commitment
                        to making every guest's stay meaningful and memorable.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- OUR VALUES -->
    <section class="about-container values-section">

        <div class="section-label">What Guides Us</div>

        <h2 class="section-title">Our Core Values</h2>

        <p>
            The principles that shape our commitment to every guest.
        </p>

        <div class="values-grid">

            <div class="value-card">
                <h3>Comfort</h3>
                <p>
                    Creating a welcoming environment where guests
                    can relax and feel at ease.
                </p>
            </div>

            <div class="value-card">
                <h3>Hospitality</h3>
                <p>
                    Treating every guest with warmth, respect,
                    and thoughtful service.
                </p>
            </div>

            <div class="value-card">
                <h3>Excellence</h3>
                <p>
                    Striving to provide a pleasant and dependable
                    accommodation experience.
                </p>
            </div>

            <div class="value-card">
                <h3>Integrity</h3>
                <p>
                    Building trust through honesty, responsibility,
                    and transparency.
                </p>
            </div>

            <div class="value-card">
                <h3>Convenience</h3>
                <p>
                    Making room browsing and reservation management
                    simple and accessible.
                </p>
            </div>

            <div class="value-card">
                <h3>Dedication</h3>
                <p>
                    Continuously working toward better guest
                    experiences and service.
                </p>
            </div>

        </div>

    </section>

    <!-- CALL TO ACTION -->
    <section class="about-cta">

        <h2>Your Stay Begins Here</h2>

        <p>
            Discover a comfortable and welcoming place for your next stay.
        </p>

        @auth
            <a href="{{ route('rooms.available') }}" class="about-button">
                Explore Our Rooms
            </a>
        @else
            <a href="{{ route('login') }}" class="about-button">
                Explore Our Rooms
            </a>
        @endauth

    </section>

</div>

@endsection