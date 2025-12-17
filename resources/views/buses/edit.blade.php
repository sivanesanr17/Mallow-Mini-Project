@extends('layouts.app')

@section('content')
    <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">

                    <div class="card shadow-lg border-0">
                        <div class="card-body">

                            <h4 class="fw-bold mb-4 text-center">Edit Bus</h4>

                            <form action="{{ route('buses.update', $bus->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                {{-- Bus Name --}}
                                <div class="mb-3">
                                    <label class="form-label">Bus Name</label>
                                    <input type="text" name="bus_name"
                                        class="form-control @error('bus_name') is-invalid @enderror"
                                        value="{{ old('bus_name', $bus->bus_name) }}" placeholder="Enter bus name">
                                    @error('bus_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Bus Type --}}
                                <div class="mb-3">
                                    <label class="form-label">Bus Type</label>
                                    <select name="bus_type" class="form-select @error('bus_type') is-invalid @enderror">
                                        <option value="">Select Bus Type</option>
                                        <option value="AC"
                                            {{ old('bus_type', $bus->bus_type) == 'AC' ? 'selected' : '' }}>AC</option>
                                        <option value="Non-AC"
                                            {{ old('bus_type', $bus->bus_type) == 'Non-AC' ? 'selected' : '' }}>Non-AC
                                        </option>
                                    </select>
                                    @error('bus_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Origin --}}
                                <div class="mb-3">
                                    <label class="form-label">Origin</label>
                                    <input type="text" name="origin"
                                        class="form-control @error('origin') is-invalid @enderror"
                                        value="{{ old('origin', $bus->origin) }}" placeholder="Enter origin city">
                                    @error('origin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Destination --}}
                                <div class="mb-3">
                                    <label class="form-label">Destination</label>
                                    <input type="text" name="destination"
                                        class="form-control @error('destination') is-invalid @enderror"
                                        value="{{ old('destination', $bus->destination) }}"
                                        placeholder="Enter destination city">
                                    @error('destination')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Times --}}
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Departure Time</label>
                                        <input type="time" name="departure_time"
                                            class="form-control @error('departure_time') is-invalid @enderror"
                                            value="{{ old('departure_time', \Carbon\Carbon::parse($bus->departure_time)->format('H:i')) }}">
                                        @error('departure_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Arrival Time</label>
                                        <input type="time" name="arrival_time"
                                            class="form-control @error('arrival_time') is-invalid @enderror"
                                            value="{{ old('arrival_time', \Carbon\Carbon::parse($bus->arrival_time)->format('H:i')) }}">
                                        @error('arrival_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Price --}}
                                <div class="mb-3">
                                    <label class="form-label">Price Per Seat</label>
                                    <input type="number" name="price_per_seat"
                                        class="form-control @error('price_per_seat') is-invalid @enderror"
                                        value="{{ old('price_per_seat', $bus->price_per_seat) }}"
                                        placeholder="Enter price per seat">
                                    @error('price_per_seat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Seats --}}
                                <div class="mb-4">
                                    <label class="form-label">Total Seats</label>
                                    <input type="number" name="total_seats"
                                        class="form-control @error('total_seats') is-invalid @enderror"
                                        value="{{ old('total_seats', $bus->total_seats) }}"
                                        placeholder="Enter total seats">
                                    @error('total_seats')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Submit --}}
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        Update Bus
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

    </div>
@endsection
