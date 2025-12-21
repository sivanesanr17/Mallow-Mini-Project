@extends('layouts.app')

@section('title', 'BlueBus | Available Buses')

@section('content')
    <div class="container py-4">

        <!-- From Home Search -->
        <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
            @if ($errors->has('destination'))
                <div class="alert alert-warning d-flex align-items-center mb-3 rounded-3">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <span>{{ $errors->first('destination') }}</span>
                </div>
            @endif
            <form action="{{ route('buses.search') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <!-- From -->
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label text-muted small mb-1">From</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-geo-alt"></i>
                            </span>
                            <select name="origin" class="form-select border-start-0 ps-0" required>
                                <option value="">Select Pickup Location</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location }}"
                                        {{ request('origin') == $location ? 'selected' : '' }}>
                                        {{ $location }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- To -->
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label text-muted small mb-1">To</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-geo-alt-fill"></i>
                            </span>
                            <select name="destination"
                                class="form-select border-start-0 ps-0 @error('destination') is-invalid @enderror" required>
                                <option value="">Select Drop Location</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location }}"
                                        {{ request('destination') == $location ? 'selected' : '' }}>
                                        {{ $location }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label text-muted small mb-1">Date</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-calendar3"></i>
                            </span>
                            <input type="date" name="date" value="{{ request('date', $travelDate) }}"
                                min="{{ \Carbon\Carbon::today()->toDateString() }}" class="form-control border-start-0 ps-0"
                                required>
                        </div>
                    </div>

                    <!-- Search -->
                    <div class="col-lg-2 col-md-6">
                        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                            <i class="bi bi-search me-1"></i>
                            Search
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <small class="text-muted">Available Buses</small>
                <h4 class="fw-bold mb-0">
                    {{ \Carbon\Carbon::parse($travelDate)->format('d M Y') }}
                </h4>
            </div>

            <span class="text-muted small">
                {{ $buses->total() }} buses found
            </span>
        </div>

        <!-- Buses Container -->
        <div class="bg-light-subtle rounded-4 p-3">

            @forelse($buses as $bus)
                <div class="card border-0 shadow-sm rounded-4 mb-3 hover-shadow">
                    <div class="card-body px-4 py-3">
                        <div class="row align-items-center">

                            <!-- Bus Info -->
                            <div class="col-md-3 mb-3 mb-md-0">
                                <h6 class="fw-semibold mb-1">{{ $bus->bus_name }}</h6>
                                <small class="text-muted">{{ $bus->bus_type }}</small>
                            </div>

                            <!-- Route -->
                            <div class="col-md-3 mb-3 mb-md-0">
                                <div class="fw-medium">{{ $bus->origin }}</div>
                                <div class="border-top border-2 my-2 w-25 opacity-50"></div>
                                <div class="fw-medium">{{ $bus->destination }}</div>
                            </div>

                            <!-- Timings -->
                            <div class="col-md-3 mb-3 mb-md-0">
                                <div class="d-flex gap-4">
                                    <div>
                                        <small class="text-muted">Departure</small>
                                        <div class="fw-semibold">{{ $bus->departure_time }}</div>
                                    </div>
                                    <div>
                                        <small class="text-muted">Arrival</small>
                                        <div class="fw-semibold">{{ $bus->arrival_time }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Price & Action -->
                            <div class="col-md-3 text-md-end">
                                <div class="fw-bold fs-5 text-success mb-1">
                                    ₹{{ number_format($bus->price_per_seat, 0) }}
                                </div>

                                <small class="text-muted d-block mb-2">
                                    {{ $bus->remaining_seats }} seats available
                                </small>

                                @auth
                                    @if ($bus->can_book)
                                        <a href="{{ route('bookings.create', [
                                            'bus' => $bus->id,
                                            'date' => request('date'),
                                        ]) }}"
                                            class="btn btn-primary btn-sm rounded-pill px-4">
                                            Book Now
                                        </a>
                                    @else
                                        <button class="btn btn-secondary btn-sm rounded-pill px-4" disabled>
                                            Not Available
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                        Login to Book
                                    </a>
                                @endauth
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <h6 class="text-muted mb-1">No buses available</h6>
                    <small class="text-muted">Try a different route or date</small>
                </div>
            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="px-2 mt-2">
            {{ $buses->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection
