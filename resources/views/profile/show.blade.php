@extends('layouts.app')

@section('title', 'BlueBus | Profile')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card shadow-lg">
                    <div class="card-body p-5">

                        {{-- Header --}}
                        <div class="d-flex align-items-center mb-4">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                                style="width: 80px; height: 80px; font-size: 2rem;">
                                {{ strtoupper(substr($user->first_name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="fw-bold mb-1">{{ $user->first_name }} {{ $user->last_name }}</h3>
                                <p class="text-muted mb-0">{{ $user->email }}</p>

                                {{-- Roles as badges --}}
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    @foreach ($user->roles as $role)
                                        <span class="badge bg-secondary">{{ ucfirst($role->name) }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Details --}}
                        <div class="mb-4">
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Full Name</span>
                                <strong>{{ $user->first_name }} {{ $user->last_name }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Email</span>
                                <strong>{{ $user->email }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Contact Number</span>
                                <strong>{{ $user->contact_number ?? 'Not provided' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Total Bookings</span>
                                <strong>{{ $user->bookings->count() }}</strong>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-4 pt-3 border-top text-end">
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-pencil-square me-2"></i>Edit Profile
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
