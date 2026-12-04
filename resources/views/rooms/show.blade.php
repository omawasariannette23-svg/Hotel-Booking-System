
@extends('layouts.app')

@section('title', 'Room Details')

@section('content')

@php
    $checkIn = request()->query('check_in');
    $checkOut = request()->query('check_out');
@endphp

<div class="details-container">

    <div class="details-card">

        {{-- Room Photo --}}
        @if ($room->image)

            <img
                src="{{ asset('storage/' . $room->image) }}"
                alt="Room {{ $room->room_number }}"
                class="details-image"
            >

        @else

            <div class="no-image">
                No room photo available.
            </div>

        @endif

        <div class="details-content">

            <h1>{{ $room->room_class }}</h1>

            <p>
                <strong>Room Number:</strong>
                {{ $room->room_number }}
            </p>

            <p>
                <strong>Bed Type:</strong>
                {{ $room->bed_type }}
            </p>

            <p>
                <strong>Maximum Occupancy:</strong>
                {{ $room->max_occupancy }} guests
            </p>

            <p>
                <strong>Room View:</strong>
                {{ $room->view_type }}
            </p>

            <p class="details-price">
                ₱{{ number_format($room->price_per_night, 2) }}
                <small>/ night</small>
            </p>

            <p>
                <strong>Room Status:</strong>
                {{ ucfirst($room->status) }}
            </p>

            <div class="details-actions">

                @if (auth()->user()->role === 'user' && $room->status === 'available')

                    <a
                        href="{{ route('reservations.create', [
                            'room_id' => $room->id,
                            'check_in' => $checkIn,
                            'check_out' => $checkOut
                        ]) }}"
                        class="reserve-button"
                    >
                        Reserve This Room
                    </a>

                @endif

                <a
                    href="{{ route('rooms.available', [
                        'check_in' => $checkIn,
                        'check_out' => $checkOut
                    ]) }}"
                    class="back-button"
                >
                    ← Back to Rooms
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
    