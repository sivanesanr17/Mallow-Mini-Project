@extends('layouts.app')

@section('title', 'BlueBus')

@section('content')

{{-- HEADER WITH SEARCH OVERLAY --}}
<div class="position-relative overflow-hidden bg-dark">
    {{-- Header Background Image --}}
    <div class="position-absolute top-0 start-0 w-100 h-100"
        style="background-image: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.4)), url('{{ asset('img/background.jpg') }}');
               background-size: cover;
               background-position: center;">
    </div>

    {{-- Content Overlay --}}
    <div class="container position-relative" style="min-height: 85vh;">
        <div class="row align-items-center justify-content-center min-vh-85" style="padding-top: 6rem;">
            <div class="col-12">

                {{-- Header Text --}}
                <div class="text-center text-white mb-5">
                    <h1 class="display-5 fw-bold mb-2">Where Every Bus Ride Feels Magical!</h1>
                    <p class="opacity-75 fs-5">Book your next journey with comfort and ease</p>
                </div>

                {{-- Search Form --}}
                <div class="bg-white rounded-4 shadow-lg p-4">

                    @if ($errors->has('destination'))
                        <div class="alert alert-warning d-flex align-items-center rounded-3 mb-3">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            <span>{{ $errors->first('destination') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('buses.search') }}" method="GET">
                        <div class="row g-3 align-items-end">

                            {{-- From --}}
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label small text-muted">From</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent">
                                        <i class="bi bi-geo-alt"></i>
                                    </span>
                                    <select name="origin" class="form-select shadow-none" required>
                                        <option value="">Select Pickup Location</option>
                                        @foreach ($locations as $location)
                                            <option value="{{ $location }}" {{ request('origin') == $location ? 'selected' : '' }}>
                                                {{ $location }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- To --}}
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label small text-muted">To</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </span>
                                    <select name="destination"
                                            class="form-select shadow-none @error('destination') is-invalid @enderror"
                                            required>
                                        <option value="">Select Drop Location</option>
                                        @foreach ($locations as $location)
                                            <option value="{{ $location }}" {{ request('destination') == $location ? 'selected' : '' }}>
                                                {{ $location }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Date --}}
                            <div class="col-lg-2 col-md-6">
                                <label class="form-label small text-muted">Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent">
                                        <i class="bi bi-calendar3"></i>
                                    </span>
                                    <input type="date"
                                           name="date"
                                           min="{{ \Carbon\Carbon::today()->toDateString() }}"
                                           class="form-control shadow-none"
                                           required>
                                </div>
                            </div>

                            {{-- Search Button --}}
                            <div class="col-lg-2 col-md-6">
                                <button type="submit" class="btn btn-dark w-100 fw-bold">
                                    <i class="bi bi-search me-1"></i> Search
                                </button>
                            </div>

                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose BlueBus?</h2>
            <p class="text-muted">Travel smarter with features built for comfort</p>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 border rounded-4 h-100">
                    <i class="bi bi-shield-check fs-1 text-dark mb-3"></i>
                    <h5 class="fw-bold">Secure Bookings</h5>
                    <p class="text-muted small">Your payments and data are protected with secure systems.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 border rounded-4 h-100">
                    <i class="bi bi-clock-history fs-1 text-dark mb-3"></i>
                    <h5 class="fw-bold">On-Time Travel</h5>
                    <p class="text-muted small">Accurate schedules and real-time availability.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 border rounded-4 h-100">
                    <i class="bi bi-headset fs-1 text-dark mb-3"></i>
                    <h5 class="fw-bold">24/7 Support</h5>
                    <p class="text-muted small">Help is always available when you need it.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
