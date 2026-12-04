
@extends('layouts.app')

@section('title', 'Explore Our Rooms')

@section('content')

<div class="rooms-page">

    <div class="rooms-heading">
        <h1>Discover Your Stay</h1>
        <p>Find the perfect room for your next relaxing getaway.</p>
    </div>

    {{-- Date Search --}}
    <div class="search-panel">

        <h3>Check Room Availability</h3>

        <form action="{{ route('rooms.available') }}" method="GET">

            <div class="search-fields">

                <div class="search-field">
                    <label for="check_in">Check-in Date</label>
                    <input
                        type="date"
                        name="check_in"
                        id="check_in"
                        value="{{ request('check_in') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >
                </div>

                <div class="search-field">
                    <label for="check_out">Check-out Date</label>
                    <input
                        type="date"
                        name="check_out"
                        id="check_out"
                        value="{{ request('check_out') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >
                </div>

                <button type="submit" class="search-btn">
                    Search Availability
                </button>

                <a href="{{ route('rooms.available') }}" class="clear-link">
                    Clear Search
                </a>

            </div>

        </form>

    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="validation-errors">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Back to Dashboard --}}
    @if (auth()->user()->role === 'admin')
        <a class="dashboard-link" href="{{ route('admin.dashboard') }}">
            ← Back to Dashboard
        </a>
    @elseif (auth()->user()->role === 'staff')
        <a class="dashboard-link" href="{{ route('staff.dashboard') }}">
            ← Back to Dashboard
        </a>
    @else
        <a class="dashboard-link" href="{{ route('user.dashboard') }}">
            ← Back to Dashboard
        </a>
    @endif

    {{-- Availability Heading --}}
    @if ($validated)
        <h2>
            Available Rooms for
            {{ \Carbon\Carbon::parse($validated['check_in'])->format('M d, Y') }}
            –
            {{ \Carbon\Carbon::parse($validated['check_out'])->format('M d, Y') }}
        </h2>
    @else
        <h2>Explore Our Rooms</h2>
        <p>Select your dates to check which rooms are available.</p>
    @endif

    {{-- Room Cards --}}
    <div class="room-grid">

        @forelse ($rooms as $room)

            <div class="room-card">

                {{-- Room Photo --}}
                @if ($room->image)
                    <img
                        src="{{ asset('storage/' . $room->image) }}"
                        alt="Room {{ $room->room_number }}"
                        class="room-image"
                    >
                @else
                    <div class="no-image">
                        Room Photo Coming Soon
                    </div>
                @endif

                <div class="room-info">

                    <h2>{{ $room->room_class }}</h2>

                    <p>
                        <strong>Room Number:</strong>
                        {{ $room->room_number }}
                    </p>

                    <p>
                        <strong>Bed Type:</strong>
                        {{ $room->bed_type }}
                    </p>

                    <p>
                        <strong>Maximum Guests:</strong>
                        {{ $room->max_occupancy }}
                    </p>

                    <p>
                        <strong>View:</strong>
                        {{ $room->view_type }}
                    </p>

                    <p class="room-price">
                        ₱{{ number_format($room->price_per_night, 2) }}
                        <small>/ night</small>
                    </p>

                    {{-- Availability --}}
                    @if ($validated)

                        @if ($room->has_conflict)
                            <div class="availability booked">
                                Already booked for your selected dates.
                            </div>
                        @else
                            <div class="availability available">
                                Available for your selected dates!
                            </div>
                        @endif

                    @else

                        <div class="availability not-searched">
                            Select dates to check availability.
                        </div>

                    @endif

                    {{-- Actions --}}
                    <div class="room-actions">

                        {{-- Pass selected dates to Room Details --}}
                        <a
                            href="{{ route('rooms.show', [
                                'room' => $room->id,
                                'check_in' => $validated['check_in'] ?? null,
                                'check_out' => $validated['check_out'] ?? null
                            ]) }}"
                            class="details-btn"
                        >
                            View Details
                        </a>

                        {{-- Direct Reservation --}}
                        @if ($validated && !$room->has_conflict && auth()->user()->role === 'user')

                            <a
                                href="{{ route('reservations.create', [
                                    'room_id' => $room->id,
                                    'check_in' => $validated['check_in'],
                                    'check_out' => $validated['check_out']
                                ]) }}"
                                class="reserve-btn"
                            >
                                Reserve Room
                            </a>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="empty-rooms">
                <h3>No operational rooms available</h3>
                <p>Please check again later.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
