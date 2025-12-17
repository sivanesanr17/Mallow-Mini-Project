@extends('layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/forms.css') }}">
@endsection
@section('content')
<div class="form-page">
    <div class="form-card">

        <h2 class="form-title">Add New Bus</h2>

        <form action="{{ route('buses.store') }}" method="POST">
            @csrf

            {{-- Bus Name --}}
            <div class="form-group">
                <label>Bus Name</label>
                <input type="text" name="bus_name" value="{{ old('bus_name') }}" placeholder="Enter bus name">
                @error('bus_name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Bus Type --}}
            <div class="form-group">
                <label>Bus Type</label>
                <select name="bus_type">
                    <option value="">Select Bus Type</option>
                    <option value="AC" {{ old('bus_type') == 'AC' ? 'selected' : '' }}>AC</option>
                    <option value="Non-AC" {{ old('bus_type') == 'Non-AC' ? 'selected' : '' }}>Non-AC</option>
                </select>
                @error('bus_type')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Origin --}}
            <div class="form-group">
                <label>Origin</label>
                <input type="text" name="origin" value="{{ old('origin') }}" placeholder="Enter origin city">
                @error('origin')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Destination --}}
            <div class="form-group">
                <label>Destination</label>
                <input type="text" name="destination" value="{{ old('destination') }}" placeholder="Enter destination city">
                @error('destination')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Departure & Arrival Time Side by Side --}}
            <div class="form-row">
                {{-- Departure Time --}}
                <div class="form-group">
                    <label for="departure_time">Departure Time</label>
                    <input type="time" id="departure_time" name="departure_time" value="{{ old('departure_time') }}" required>
                    <small>Use 24-hour format (HH:MM)</small>
                    @error('departure_time')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Arrival Time --}}
                <div class="form-group">
                    <label for="arrival_time">Arrival Time</label>
                    <input type="time" id="arrival_time" name="arrival_time" value="{{ old('arrival_time') }}" required>
                    <small>Use 24-hour format (HH:MM)</small>
                    @error('arrival_time')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Price --}}
            <div class="form-group">
                <label>Price Per Seat</label>
                <input type="number" name="price_per_seat" value="{{ old('price_per_seat') }}" placeholder="Enter price per seat" step="0.01">
                @error('price_per_seat')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Seats --}}
            <div class="form-group">
                <label>Total Seats</label>
                <input type="number" name="total_seats" value="{{ old('total_seats') }}" placeholder="Enter total seats">
                @error('total_seats')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-submit">Add Bus</button>

        </form>

    </div>
</div>
@endsection