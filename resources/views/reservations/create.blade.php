
@extends('layouts.app')

@section('title', 'Make a Reservation')

@section('content')

<div class="reservation-container">

    <a href="{{ route('user.dashboard') }}" class="back-link">
        ← Back to Dashboard
    </a>

    <h2>Make a Reservation</h2>

    {{-- Success Message --}}
    @if (session('success'))
        <p class="success-message">
            {{ session('success') }}
        </p>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="error-message">
            <strong>Please correct the following:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Reservation Form --}}
    <form action="{{ route('reservations.store') }}" method="POST">

        @csrf

        {{-- Select Room --}}
        <div class="reservation-field">

            <label for="room_id">Select Room:</label>

            <select name="room_id" id="room_id" required>

                <option value="">Choose a room</option>

                @foreach ($rooms as $room)

                    <option
                        value="{{ $room->id }}"
                        {{ old('room_id', $selectedRoomId ?? request('room_id')) == $room->id ? 'selected' : '' }}>
                        Room {{ $room->room_number }}
                        - {{ $room->room_class }}
                        - ₱{{ number_format($room->price_per_night, 2) }} per night
                    </option>

                @endforeach

            </select>

        </div>

        {{-- Check-in Date --}}
        <div class="reservation-field">

            <label for="check_in">Check-in Date:</label>

            <input
                type="date"
                name="check_in"
                id="check_in"
                value="{{ old('check_in', $checkIn ?? request('check_in')) }}"
                min="{{ date('Y-m-d') }}"
                required
            >

        </div>

        {{-- Check-out Date --}}
        <div class="reservation-field">

            <label for="check_out">Check-out Date:</label>

            <input
                type="date"
                name="check_out"
                id="check_out"
                value="{{ old('check_out', $checkOut ?? request('check_out')) }}"
                min="{{ date('Y-m-d') }}"
                required
            >

        </div>

        <button type="submit" class="submit-button">
            Submit Reservation
        </button>

    </form>

</div>

@endsection
