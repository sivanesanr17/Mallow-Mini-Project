@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Bookings</h2>

    @if(isset($bus))
        <h4>Bus: {{ $bus->name ?? $bus->id }}</h4>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Bus</th>
                <th>Date of Booking</th>
                <th>Seats</th>
                <th>Payment Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->user->name ?? '-' }}</td>
                <td>{{ $booking->bus->name ?? $booking->bus->id }}</td>
                <td>{{ $booking->date_of_booking }}</td>
                <td>
                    @foreach($booking->seats as $seat)
                        {{ $seat->seat_number }}@if(!$loop->last), @endif
                    @endforeach
                </td>
                <td>{{ ucfirst($booking->payment_status) }}</td>
                <td>
                    <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-primary">View</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No bookings found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
