{{-- resources/views/profile.blade.php --}}
@extends('layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection
@section('content')
<section class="section__container profile__container">
    <div class="profile__card">
{{-- Header --}}
<div class="profile__header">
    <div class="profile__avatar">
        {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
    </div>
    <h2 class="profile__name">
        {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
    </h2>
    <p class="profile__email">
        {{ Auth::user()->email }}
    </p>

    {{-- Roles as badges --}}
    <div class="profile__roles mt-2">
        @foreach(Auth::user()->roles as $role)
            <span class="badge badge-primary">{{ ucfirst($role->name) }}</span>
        @endforeach
    </div>
</div>


        {{-- Details --}}
        <div class="profile__details">
            <div class="profile__row">
                <span>Full Name</span>
                <strong>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</strong>
            </div>

            <div class="profile__row">
                <span>Email</span>
                <strong>{{ Auth::user()->email }}</strong>
            </div>

            <div class="profile__row">
                <span>Contact Number</span>
                <strong>{{ Auth::user()->contact_number ?? 'Not provided' }}</strong>
            </div>

            {{-- Number of Bookings --}}
            <div class="profile__row">
                <span>Total Bookings</span>
                <strong>{{ Auth::user()->bookings->count() }}</strong>
            </div>
        </div>

        {{-- Actions --}}
        <div class="profile__actions">
            <a href="{{ route('profile.edit') }}" class="btn btn-outline">
                Edit Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>
        </div>

    </div>
</section>
@endsection
