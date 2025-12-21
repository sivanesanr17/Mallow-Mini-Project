@extends('layouts.app')

@section('title','BlueBus | Add Bus')

@section('content')
<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-lg border-0">
                <div class="card-body p-4">

                    {{-- Header --}}
                    <div class="mb-4">
                        <h3 class="fw-bold mb-1">Add New Bus</h3>
                        <p class="text-muted mb-0">Enter bus details and schedule</p>
                    </div>

                    <form action="{{ route('buses.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">

                            {{-- Bus Name --}}
                            <div class="col-md-6">
                                <label class="form-label">Bus Name</label>
                                <input type="text"
                                       name="bus_name"
                                       value="{{ old('bus_name') }}"
                                       class="form-control @error('bus_name') is-invalid @enderror"
                                       required>
                                @error('bus_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Bus Type --}}
                            <div class="col-md-6">
                                <label class="form-label">Bus Type</label>
                                <select name="bus_type"
                                        class="form-select @error('bus_type') is-invalid @enderror"
                                        required>
                                    <option value="">Select Bus Type</option>
                                    <option value="AC" {{ old('bus_type') === 'AC' ? 'selected' : '' }}>AC</option>
                                    <option value="Non-AC" {{ old('bus_type') === 'Non-AC' ? 'selected' : '' }}>Non-AC</option>
                                </select>
                                @error('bus_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Origin --}}
                            <div class="col-md-6">
                                <label class="form-label">Origin</label>
                                <select name="origin"
                                        class="form-select @error('origin') is-invalid @enderror"
                                        required>
                                    <option value="">Select Pickup Location</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location }}"
                                            {{ old('origin') === $location ? 'selected' : '' }}>
                                            {{ $location }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('origin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Destination --}}
                            <div class="col-md-6">
                                <label class="form-label">Destination</label>
                                <select name="destination"
                                        class="form-select @error('destination') is-invalid @enderror"
                                        required>
                                    <option value="">Select Drop Location</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location }}"
                                            {{ old('destination') === $location ? 'selected' : '' }}>
                                            {{ $location }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('destination')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Departure Time --}}
                            <div class="col-md-6">
                                <label class="form-label">Departure Time</label>
                                <input type="time"
                                       name="departure_time"
                                       value="{{ old('departure_time') }}"
                                       class="form-control @error('departure_time') is-invalid @enderror"
                                       required>
                                @error('departure_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Arrival Time --}}
                            <div class="col-md-6">
                                <label class="form-label">Arrival Time</label>
                                <input type="time"
                                       name="arrival_time"
                                       value="{{ old('arrival_time') }}"
                                       class="form-control @error('arrival_time') is-invalid @enderror"
                                       required>
                                @error('arrival_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Price --}}
                            <div class="col-md-6">
                                <label class="form-label">Price Per Seat</label>
                                <input type="number"
                                       name="price_per_seat"
                                       value="{{ old('price_per_seat') }}"
                                       step="0.01"
                                       class="form-control @error('price_per_seat') is-invalid @enderror"
                                       required>
                                @error('price_per_seat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Seats --}}
                            <div class="col-md-6">
                                <label class="form-label">Total Seats</label>
                                <input type="number"
                                       name="total_seats"
                                       value="{{ old('total_seats') }}"
                                       class="form-control @error('total_seats') is-invalid @enderror"
                                       required>
                                @error('total_seats')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('buses.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Add Bus
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
