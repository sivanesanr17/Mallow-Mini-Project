@extends('layouts.app')

@section('title', 'BlueBus | '. $booking->id);

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <div class="card shadow-sm">
                    <!-- Header -->
                    <div class="card-header {{ $booking->trashed() ? 'bg-danger' : 'bg-success' }} text-white text-center">
                        <h5 class="mb-0">
                            @if ($booking->trashed())
                                <i class="bi bi-x-circle-fill me-2"></i>
                                Booking Canceled
                            @else
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Booking Confirmed
                            @endif
                        </h5>
                    </div>

                    <div class="card-body">

                        <!-- Success Message -->
                        <div class="alert {{ $booking->trashed() ? 'alert-danger' : 'alert-success' }} text-center">
                            @if ($booking->trashed())
                                This booking has been canceled.
                            @else
                                Your ticket has been booked successfully.
                            @endif
                        </div>


                        <!-- Booking Details -->
                        <div class="mb-4">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">
                                Booking Details
                            </h6>

                            <div class="row mb-2">
                                <div class="col-6 text-muted">Booking ID</div>
                                <div class="col-6 fw-semibold">#{{ $booking->id }}</div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 text-muted">Date</div>
                                <div class="col-6">{{\Carbon\Carbon::parse($booking->date_of_booking)->format('d-m-Y')}}</div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 text-muted">Bus</div>
                                <div class="col-6">{{ $booking->bus->bus_name }}</div>
                            </div>

                            <div class="row">
                                <div class="col-6 text-muted">Route</div>
                                <div class="col-6">
                                    <span class="badge bg-light text-dark">
                                        {{ $booking->bus->origin }}
                                    </span>
                                    →
                                    <span class="badge bg-light text-dark">
                                        {{ $booking->bus->destination }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-6 text-muted">Departure Time</div>
                                <div class="col-6">{{ \Carbon\Carbon::parse($booking->bus->departure_time)->format('H:i') }}</div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-6 text-muted">Arrival Time</div>
                                <div class="col-6">{{ \Carbon\Carbon::parse($booking->bus->arrival_time)->format('H:i') }}</div>
                            </div>

                        </div>

                        <!-- Seat Details -->
                        <div class="mb-4">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">
                                Seat Details
                            </h6>

                            <p class="mb-2">
                                <span class="text-muted">Passengers:</span>
                                <span class="fw-semibold">{{ $booking->seats->count() }}</span>
                            </p>

                            <div>
                                <span class="text-muted d-block mb-2">Seat Numbers:</span>
                                @foreach ($booking->seats as $seat)
                                    <span class="badge bg-secondary me-1 mb-1">
                                        {{ $seat->seat_number }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('bookings.my') }}" class="btn btn-success">
                                View My Bookings
                            </a>
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                                Return Home
                            </a>
                        </div>

                        <!-- Footer Note -->
                        @if (!$booking->trashed())
                            <p class="text-center text-muted small mt-3 mb-0">
                                A confirmation email & ticket has been sent to your registered email.
                            </p>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
