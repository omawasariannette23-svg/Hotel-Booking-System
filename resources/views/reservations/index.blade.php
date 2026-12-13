@extends('layouts.app')

@section('title', 'My Reservations')

@section('content')

    <div class="my-reservations">

        <a href="{{ route('user.dashboard') }}" class="back-link">
            ← Back to Dashboard
        </a>

        <h2 class="page-heading">My Reservations</h2>

        <p class="page-description">
            View your bookings and check the status of your reservations.
        </p>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="message success-message">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="message error-message">
                {{ session('error') }}
            </div>
        @endif

        {{-- EMPTY RESERVATIONS --}}
        @if ($reservations->isEmpty())

            <div class="empty-state">
                <h3>You Have No Reservations Yet</h3>

                <p>
                    Your bookings will appear here once you make a reservation.
                </p>

                <a href="{{ route('rooms.available') }}" class="browse-button">
                    Browse Available Rooms
                </a>
            </div>

        @else

            <div class="table-container">

                <table class="reservation-table">

                    <colgroup>
                        <col style="width: 17%">
                        <col style="width: 8%">
                        <col style="width: 17%">
                        <col style="width: 19%">
                        <col style="width: 12%">
                        <col style="width: 12%">
                        <col style="width: 15%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th>Booking Reference</th>
                            <th>Room</th>
                            <th>Stay Dates</th>
                            <th>Actual Stay</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($reservations as $reservation)

                            <tr>

                                {{-- BOOKING REFERENCE --}}
                                <td data-label="Booking Reference">
                                    <div class="booking-reference">
                                        {{ $reservation->booking_reference }}
                                    </div>
                                </td>

                                {{-- ROOM NUMBER --}}
                                <td data-label="Room">
                                    <span class="room-number">
                                        {{ $reservation->room->room_number }}
                                    </span>
                                </td>

                                {{-- STAY DATES --}}
                                <td data-label="Stay Dates">

                                    <div class="date-info">

                                        <div>
                                            <span class="date-label">IN:</span>

                                            <span class="date-value">
                                                {{ $reservation->check_in->format('M d, Y') }}
                                            </span>
                                        </div>

                                        <div>
                                            <span class="date-label">OUT:</span>

                                            <span class="date-value">
                                                {{ $reservation->check_out->format('M d, Y') }}
                                            </span>
                                        </div>

                                    </div>

                                </td>

                                {{-- ACTUAL STAY --}}
                                <td data-label="Actual Stay">

                                    <div class="date-info">

                                        <div>
                                            <span class="date-label">IN:</span>

                                            @if ($reservation->actual_check_in)

                                                <span class="date-value">
                                                    {{ $reservation->actual_check_in->format('M d, Y h:i A') }}
                                                </span>

                                            @else

                                                <span class="muted">
                                                    Not checked in
                                                </span>

                                            @endif
                                        </div>

                                        <div>
                                            <span class="date-label">OUT:</span>

                                            @if ($reservation->actual_check_out)

                                                <span class="date-value">
                                                    {{ $reservation->actual_check_out->format('M d, Y h:i A') }}
                                                </span>

                                            @else

                                                <span class="muted">
                                                    Not checked out
                                                </span>

                                            @endif
                                        </div>

                                    </div>

                                </td>

                                {{-- TOTAL AMOUNT --}}
                                <td data-label="Amount">

                                    <span class="amount">
                                        ₱{{ number_format($reservation->total_amount, 2) }}
                                    </span>

                                </td>

                                {{-- RESERVATION STATUS --}}
                                <td data-label="Status">

                                    <span class="status status-{{ str_replace('_', '-', $reservation->booking_status) }}">
                                        {{ ucfirst(str_replace('_', ' ', $reservation->booking_status)) }}
                                    </span>

                                </td>

                                {{-- CUSTOMER ACTIONS --}}
                                <td data-label="Actions">

                                    @if (in_array($reservation->booking_status, ['pending', 'confirmed']))

                                        <form action="{{ route('reservations.cancel', $reservation->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to cancel this reservation?');">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="cancel-button">
                                                Cancel
                                            </button>

                                        </form>

                                    @else

                                        <span class="muted">
                                            No actions available
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

@endsection