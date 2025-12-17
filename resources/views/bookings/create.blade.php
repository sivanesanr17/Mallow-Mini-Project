@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Book Seats for Bus: {{ $bus->name ?? $bus->id }}</h2>

    {{-- Step 1: Select travel date if not selected yet --}}
    @if(empty($date))
        <form method="GET" action="{{ route('bookings.create', $bus->id) }}">
            <div class="mb-3">
                <label for="date" class="form-label">Select Travel Date</label>
                <input type="date" name="date" id="date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Check Available Seats</button>
        </form>
    @else
        {{-- Step 2: Show available seats for selected date --}}
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf
            <input type="hidden" name="bus_id" value="{{ $bus->id }}">
            <input type="hidden" name="date_of_booking" value="{{ $date }}">

            <h4>Available Seats on {{ $date }}</h4>
            <div class="row">
                @forelse ($availableSeats as $seat)
                    <div class="col-2 mb-2">
                        <div class="form-check">
                            <input class="form-check-input seat-checkbox" type="checkbox" data-seat-id="{{ $seat->id }}"
                                name="seats[{{ $seat->id }}][seat_id]" value="{{ $seat->id }}" id="seat{{ $seat->id }}">
                            <label class="form-check-label" for="seat{{ $seat->id }}">
                                {{ $seat->seat_number }}
                            </label>
                            <input type="text" class="form-control mt-1 passenger-name"
                                name="seats[{{ $seat->id }}][passenger_name]" placeholder="Passenger Name" disabled>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-danger">No seats available on this date.</p>
                    </div>
                @endforelse
            </div>

            @if($availableSeats->count() > 0)
                <button type="submit" class="btn btn-success mt-3">Book Now</button>
            @endif
        </form>
    @endif
</div>


<script>
document.querySelectorAll('.seat-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const seatId = this.dataset.seatId;
        const input = document.querySelector(`input[name='seats[${seatId}][passenger_name]']`);
        input.disabled = !this.checked;
    });
});
</script>
@endsection
