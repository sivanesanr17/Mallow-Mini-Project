@extends('layouts.app')

@section('title', 'Forgot Password | BusTraveller')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow-lg border-0">
                <div class="card-body p-4">

                    {{-- Title --}}
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Forgot Password 🔐</h3>
                        <p class="text-muted mb-0">
                            Enter your email and we’ll send you a password reset link
                        </p>
                    </div>

                    {{-- Status Message --}}
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Reset Form --}}
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="Enter your registered email"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Send Password Reset Link
                            </button>
                        </div>
                    </form>

                    {{-- Back to login --}}
                    <div class="text-center">
                        <p class="mb-0">
                            Remembered your password?
                            <a href="{{ route('login') }}" class="fw-semibold">
                                Back to login
                            </a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
