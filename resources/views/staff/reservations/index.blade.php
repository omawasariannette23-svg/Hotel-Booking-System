
@extends('layouts.app')

@section('title', 'Manage Reservations')
@section('main-class', 'wide-main')

@section('content')

<div class="reservations-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Manage Reservations</h1>
            <p class="page-subtitle">
                View and manage all active customer reservations.
            </p>
        </div>

        <a href="{{ route('staff.reservations.history') }}" class="history-link">
            View Reservation History
        </a>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="summary-grid">

        <div class="summary-card">
            <p>Pending Reservations</p>
            <h2>{{ $pendingCount }}</h2>
        </div>

        <div class="summary-card">
            <p>Confirmed Reservations</p>
            <h2>{{ $confirmedCount }}</h2>
        </div>

        <div class="summary-card">
            <p>Currently Checked In</p>
            <h2>{{ $checkedInCount }}</h2>
        </div>

    </div>

    {{-- FILTERS --}}
    <div class="filters-card">

        <h2 class="filters-title">Search and Filter Reservations</h2>

        <form action="{{ route('staff.reservations.index') }}" method="GET">

            <div class="filter-grid">

                <div class="filter-group">
                    <label for="search">Search</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Booking reference or customer name"
                    >
                </div>

                <div class="filter-group">
                    <label for="month">Check-in Month</label>
                    <select name="month" id="month">
                        <option value="">All Months</option>

                        @foreach(range(1, 12) as $month)
                            <option value="{{ $month }}"
                                {{ request('month') == $month ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($month)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label for="year">Check-in Year</label>
                    <select name="year" id="year">
                        <option value="">All Years</option>

                        @foreach(range(now()->year - 2, now()->year + 2) as $year)
                            <option value="{{ $year }}"
                                {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="">All Active</option>

                        <option value="pending"
                            {{ request('status') == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="confirmed"
                            {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                            Confirmed
                        </option>

                        <option value="checked_in"
                            {{ request('status') == 'checked_in' ? 'selected' : '' }}>
                            Checked In
                        </option>
                    </select>
                </div>

                <button type="submit" class="filter-button">
                    Apply Filters
                </button>

                <a href="{{ route('staff.reservations.index') }}" class="reset-button">
                    Reset
                </a>

            </div>

        </form>
    </div>

    {{-- RESERVATIONS TABLE --}}
    <div class="table-card">

        <div class="table-heading">
            <h2>Active Reservations</h2>
            <span>{{ $reservations->total() }} reservation(s) found</span>
        </div>

        <div class="table-responsive">

            <table class="reservations-table">

                <thead>
                    <tr>
                        <th>Booking Reference</th>
                        <th>Customer</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($reservations as $reservation)

                        <tr>

                            <td>
                                <span class="booking-reference">
                                    {{ $reservation->booking_reference }}
                                </span>
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $reservation->user->first_name }}
                                    {{ $reservation->user->last_name }}
                                </div>

                                <div class="customer-email">
                                    {{ $reservation->user->email }}
                                </div>
                            </td>

                            <td>
                                {{ $reservation->room->room_number }}
                                <br>
                                <small>{{ $reservation->room->room_class }}</small>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($reservation->check_in)->format('M d, Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($reservation->check_out)->format('M d, Y') }}
                            </td>

                            <td>
                                ₱{{ number_format($reservation->total_amount, 2) }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $reservation->booking_status }}">
                                    {{ ucfirst(str_replace('_', ' ', $reservation->booking_status)) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    @if($reservation->booking_status === 'pending')

                                        <form action="{{ route('staff.reservations.confirm', $reservation->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="action-button approve-button">
                                                Approve
                                            </button>
                                        </form>

                                        <form action="{{ route('staff.reservations.deny', $reservation->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="action-button deny-button">
                                                Deny
                                            </button>
                                        </form>

                                    @elseif($reservation->booking_status === 'confirmed')

                                        @php
                                            $today = now()->toDateString();
                                            $checkInDate = \Carbon\Carbon::parse($reservation->check_in)->toDateString();
                                            $checkOutDate = \Carbon\Carbon::parse($reservation->check_out)->toDateString();
                                        @endphp

                                        @if($today < $checkInDate)

                                            <span class="action-note">
                                                Upcoming
                                            </span>

                                        @elseif($today >= $checkInDate && $today < $checkOutDate)

                                            <form action="{{ route('staff.reservations.checkin', $reservation->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="action-button checkin-button">
                                                    Check In
                                                </button>
                                            </form>

                                        @else

                                            <span class="action-note">
                                                Check-in period ended
                                            </span>

                                        @endif

                                    @elseif($reservation->booking_status === 'checked_in')

                                        <form action="{{ route('staff.reservations.checkout', $reservation->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="action-button checkout-button">
                                                Check Out
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    No active reservations found.
                                    <br>
                                    Try changing your search or filters.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($reservations->hasPages())
            <div class="pagination-container">
                {{ $reservations->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
