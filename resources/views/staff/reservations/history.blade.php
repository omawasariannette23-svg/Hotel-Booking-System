
@extends('layouts.app')

@section('title', 'Reservation History')
@section('main-class', 'wide-main')

@section('content')

<div class="history-page">

    <div class="page-header">
        <div>
            <h1 class="page-title">Reservation History</h1>
            <p class="page-subtitle">
                View completed and cancelled customer reservations.
            </p>
        </div>

        <a href="{{ route('staff.reservations.index') }}" class="back-link">
            Back to Manage Reservations
        </a>
    </div>

    {{-- FILTERS --}}
    <div class="filters-card">

        <h2 class="filters-title">Search and Filter History</h2>

        <form action="{{ route('staff.reservations.history') }}" method="GET">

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
                        <option value="">All History</option>

                        <option value="completed"
                            {{ request('status') == 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>

                        <option value="cancelled"
                            {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>
                    </select>
                </div>

                <button type="submit" class="filter-button">
                    Apply Filters
                </button>

                <a href="{{ route('staff.reservations.history') }}" class="reset-button">
                    Reset
                </a>

            </div>

        </form>
    </div>

    {{-- HISTORY TABLE --}}
    <div class="table-card">

        <div class="table-heading">
            <h2>Past Reservations</h2>
            <span>{{ $reservations->total() }} record(s) found</span>
        </div>

        <div class="table-responsive">

            <table class="history-table">

                <thead>
                    <tr>
                        <th>Booking Reference</th>
                        <th>Customer</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total Amount</th>
                        <th>Status</th>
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

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    No reservation history found.
                                    <br>
                                    Completed and cancelled reservations will appear here.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($reservations->hasPages())
            <div class="pagination-container">
                {{ $reservations->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
