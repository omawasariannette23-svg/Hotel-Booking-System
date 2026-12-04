
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('main-class', 'admin-dashboard-main')

@section('content')

<div class="admin-dashboard">

    <h2 class="dashboard-heading">Welcome, Administrator!</h2>

    <p class="dashboard-subtitle">
        Manage hotel operations, room information, and customer reservations.
    </p>

    <div class="heading-line"></div>

    <h3 class="section-heading">Hotel Management</h3>

    <div class="dashboard-list">

        <!-- MANAGE ROOMS -->

        <div class="dashboard-card rooms-management-card"
            style="background-image:
                linear-gradient(
                    rgba(10, 30, 45, 0.62),
                    rgba(10, 30, 45, 0.62)
                ),
                url('{{ asset('images/hotel-hero.jpg') }}');">

            <div class="card-content">

                <h4>Manage Rooms</h4>

                <p class="card-description">
                    Add new rooms, update room information,
                    manage room details, and maintain room records.
                </p>

                <a href="{{ route('admin.rooms.index') }}" class="dashboard-button">
                    Manage Rooms →
                </a>

            </div>

        </div>

        <!-- AVAILABLE ROOMS -->

        <div class="dashboard-card available-rooms-card"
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

                <a href="{{ route('rooms.available') }}" class="dashboard-button">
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

                <a href="{{ route('staff.reservations.index') }}" class="dashboard-button">
                    Manage Reservations →
                </a>

            </div>

        </div>

        <!-- MANAGE STAFF ACCOUNTS -->

        <div class="dashboard-card staff-management-card"
            style="background-image:
                linear-gradient(
                    rgba(10, 30, 45, 0.62),
                    rgba(10, 30, 45, 0.62)
                ),
                url('{{ asset('images/hotel-hero.jpg') }}');">

            <div class="card-content">

                <h4>Manage Staff Accounts</h4>

                <p class="card-description">
                    Create staff accounts, view registered staff members,
                    and manage staff access to the hotel system.
                </p>

                <a href="{{ route('admin.staff.index') }}" class="dashboard-button">
                    Manage Staff Accounts →
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
