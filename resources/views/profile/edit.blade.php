@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<section class="section__container profile__container">

    <div class="profile__card">

        {{-- Header --}}
        <div class="profile__header">
            <h2>Edit Profile</h2>
            <p class="profile__email">Update your personal information</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            {{-- First Name --}}
            <div class="form__group">
                <label>First Name</label>
                <input type="text"
                       name="first_name"
                       value="{{ old('first_name', $user->first_name) }}"
                       required>
                @error('first_name')
                    <span class="form__error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Last Name --}}
            <div class="form__group">
                <label>Last Name</label>
                <input type="text"
                       name="last_name"
                       value="{{ old('last_name', $user->last_name) }}"
                       required>
                @error('last_name')
                    <span class="form__error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form__group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       required>
                @error('email')
                    <span class="form__error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Contact Number --}}
            <div class="form__group">
                <label>Contact Number</label>
                <input type="text"
                       name="contact_number"
                       value="{{ old('contact_number', $user->contact_number) }}">
                @error('contact_number')
                    <span class="form__error">{{ $message }}</span>
                @enderror
            </div>

            <hr class="form__divider">

            {{-- Password --}}
            <h4 class="form__subtitle">
                Change Password <span>(optional)</span>
            </h4>

            <div class="form__group">
                <label>New Password</label>
                <input type="password" name="password">
                @error('password')
                    <span class="form__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form__group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation">
            </div>

            {{-- Actions --}}
            <div class="profile__actions">
                <a href="{{ route('profile.show') }}" class="btn btn-outline">
                    Cancel
                </a>

                <button type="submit" class="btn">
                    Save Changes
                </button>
            </div>

        </form>
    </div>

</section>
@endsection
