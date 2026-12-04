
@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('main-class', 'staff-dashboard-main')

@section('content')

<div class="staff-dashboard">

    <h2 class="dashboard-heading">Staff Dashboard</h2>

    <p class="dashboard-subtitle">
        Manage room availability and customer reservations.
    </p>

    <div class="heading-line"></div>

    <h3 class="section-heading">Hotel Operations</h3>

    <div class="dashboard-list">

        <!-- AVAILABLE ROOMS -->

        <div class="dashboard-card rooms-card"
            style="background-image:
                linear-gradient(
                    rgba(10, 30, 45, 0.62),
                    rgba(10, 30, 45, 0.62)
                ),
                url('{{ asset('images/view-photo.jfif') }}');">

            <div class="card-content">

                <h4>Available Rooms</h4>

                <p class="card-description">
                    View room information, check room availability,
                    and review the hotel's accommodations.
                </p>

                <a
                    href="{{ route('rooms.available') }}"
                    class="dashboard-button"
                >
                    View Rooms →
                </a>

            </div>

        </div>

        <!-- MANAGE RESERVATIONS -->

        <div class="dashboard-card reservations-card"
            style="background-image:
                linear-gradient(
                    rgba(10, 30, 45, 0.62),
                    rgba(10, 30, 45, 0.62)
                ),
                url('{{ asset('images/reservation-photo.jfif') }}');">

            <div class="card-content">

                <h4>Manage Reservations</h4>

                <p class="card-description">
                    Review customer bookings and manage reservation
                    approvals, guest check-ins, and check-outs.
                </p>

                <a
                    href="{{ route('staff.reservations.index') }}"
                    class="dashboard-button"
                >
                    Manage Reservations →
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
