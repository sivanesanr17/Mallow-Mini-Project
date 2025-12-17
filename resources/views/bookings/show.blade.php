@extends('layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">
@endsection
@section('content')
<div class="booking-details-page">
    <div class="booking-details-card">

        <div class="booking-header">
            <h2>Booking Details</h2>
            <span class="booking-id">#{{ $booking->id }}</span>
        </div>

        <div class="booking-info">
            <div class="info-row">
                <span>User</span>
                <strong>{{ $booking->user->name ?? '-' }}</strong>
            </div>

            <div class="info-row">
                <span>Bus</span>
                <strong>{{ $booking->bus->name ?? 'Bus #' . $booking->bus->id }}</strong>
            </div>

            <div class="info-row">
                <span>Date Of Booking</span>
                <strong>{{ \Carbon\Carbon::parse($booking->date_of_booking)->format('d M Y') }}</strong>
            </div>

            <div class="info-row">
                <span>Payment Status</span>
                <strong class="status {{ $booking->payment_status }}">
                    {{ ucfirst($booking->payment_status) }}
                </strong>
            </div>
        </div>

        <hr class="divider">

        <h4 class="section-title">Seats & Passengers</h4>

        <div class="seats-list">
            @foreach($booking->seats as $seat)
                <div class="seat-card">
                    <span class="seat-number">{{ $seat->seat_number }}</span>
                    <span class="passenger-name">
                        {{ $seat->pivot->passenger_name ?? 'Not Provided' }}
                    </span>
                </div>
            @endforeach
        </div>

        @if(Auth::id() === $booking->user_id)
            <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" class="cancel-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-cancel"
                    onclick="return confirm('Are you sure you want to cancel this booking?')">
                    Cancel Booking
                </button>
            </form>
        @endif

    </div>
</div>
@endsection
