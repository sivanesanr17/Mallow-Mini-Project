@extends('layouts.app')

@section('title', 'BlueBus | Select Seats')

@section('content')
    <div class="container py-4">
        <h4 class="fw-bold mb-4">
            Book Your Seat – {{ $bus->bus_name }}
        </h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            <input type="hidden" name="bus_id" value="{{ $bus->id }}">
            <input type="hidden" name="date_of_booking" value="{{ $date }}">

            <div class="row g-4">

                <!-- Seat Selection -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3 text-uppercase text-muted">
                                Select Seats
                            </h6>

                            <div class="d-flex flex-column gap-3">
                                <!-- Front Side Label -->
                                <div class="text-center">
                                    <span class="badge bg-light text-dark fw-bold border d-inline-block"
                                        style="min-width: 220px; padding: 0.5rem 1rem;">
                                        FRONT SIDE
                                    </span>
                                </div>

                                <!-- Driver Seat Label -->
                                <div class="text-center mb-1">
                                    <span class="badge bg-light text-muted border border-dashed p-2 ms-8"
                                        style="margin-left: 10rem;">
                                        DRIVER
                                    </span>
                                </div>

                                <!-- Seat Rows -->
                                @forelse($seatChunks as $seats)
                                    <div class="d-flex justify-content-center align-items-center gap-4">

                                        <!-- Left Side Seats (2 seats) -->
                                        <div class="d-flex gap-2">
                                            @foreach ($seats->slice(0, 2) as $seat)
                                                <div class="p-0">
                                                    <input type="checkbox" class="form-check-input d-none seat-checkbox"
                                                        name="seats[]" id="seat-{{ $seat->id }}"
                                                        value="{{ $seat->id }}" data-seat="{{ $seat->seat_number }}"
                                                        data-price="{{ $bus->price_per_seat }}"
                                                        {{ $seat->is_booked ? 'disabled' : '' }}>
                                                    <label
                                                        class="btn btn-outline-secondary seat-label d-flex align-items-center justify-content-center rounded-2 {{ $seat->is_booked ? 'bg-danger text-white border-danger' : '' }}"
                                                        style="width: 35px; height: 35px;" for="seat-{{ $seat->id }}">
                                                        {{ $seat->seat_number }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Right Side Seats (3 seats) -->
                                        <div class="d-flex gap-2">
                                            @foreach ($seats->slice(2, 3) as $seat)
                                                <div class="form-check p-0">
                                                    <input type="checkbox" class="form-check-input d-none seat-checkbox"
                                                        name="seats[]" id="seat-{{ $seat->id }}"
                                                        value="{{ $seat->id }}" data-seat="{{ $seat->seat_number }}"
                                                        data-price="{{ $bus->price_per_seat }}"
                                                        {{ $seat->is_booked ? 'disabled' : '' }}>
                                                    <label
                                                        class="btn btn-outline-secondary seat-label d-flex align-items-center justify-content-center rounded-2 {{ $seat->is_booked ? 'bg-danger text-white border-danger' : '' }}"
                                                        style="width: 35px; height: 35px;" for="seat-{{ $seat->id }}">
                                                        {{ $seat->seat_number }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-danger text-center">No Seats Available</p>
                                @endforelse

                                <!-- Back Side Label -->
                                <div class="text-center mt-1">
                                    <span class="badge bg-light text-dark fw-bold border d-inline-block"
                                        style="min-width: 220px; padding: 0.5rem 1rem;">
                                        BACK SIDE
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bus Details -->
                <div class="col-lg-4">
                    <div>
                        <div class="card shadow-sm border-0 rounded-4">
                            <div class="card-body">

                                <!-- Title -->
                                <h5 class="fw-bold mb-4 text-center">Bus Details</h5>

                                <!-- Bus Info -->
                                <ul class="list-unstyled mb-4">
                                    <li class="mb-2"><strong class="text-dark me-2">Bus:</strong> <span
                                            class="text-secondary">{{ $bus->bus_name }}</span></li>
                                    <li class="mb-2"><strong class="text-dark me-2">Type:</strong> <span
                                            class="text-secondary">{{ $bus->bus_type }}</span></li>
                                    <li class="mb-2"><strong class="text-dark me-2">Route:</strong> <span
                                            class="text-secondary">{{ $bus->origin }} → {{ $bus->destination }}</span>
                                    </li>
                                    <li class="mb-2"><strong class="text-dark me-2">Date:</strong> <span
                                            class="text-secondary">{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
                                    </li>
                                </ul>

                                <hr>

                                <!-- Selected Seats -->
                                <p class="fw-semibold mb-2 fs-6">
                                    Selected Seats: <span id="selectedSeats" class="text-primary fw-bold">None</span>
                                </p>

                                <!-- Total Amount -->
                                <p class="fw-bold fs-5 mb-4">
                                    Total: <span class="text-success">₹<span id="totalAmount">0</span></span>
                                </p>

                                <!-- Pay Button -->
                                <button type="submit" class="btn btn-success w-100 rounded-3">
                                    Pay Now
                                </button>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
    <script src="{{ asset('js/seat-selection.js') }}"></script>
@endsection
