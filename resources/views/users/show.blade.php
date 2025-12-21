@extends('layouts.app')

@section('title', 'BlueBus | '. $user->first_name)

@section('content')
    <div class="container py-5">

        <div class="card shadow-lg border-0 rounded-4">

            {{-- Header --}}
            <div class="card-body border-bottom">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                            style="width:70px;height:70px;font-size:28px;">
                            {{ strtoupper(substr($user->first_name, 0, 1)) }}
                        </div>

                        <div>
                            <h4 class="mb-0 fw-bold">
                                {{ $user->first_name }} {{ $user->last_name }}
                            </h4>
                            <small class="text-muted">{{ $user->email }}</small>
                        </div>
                    </div>

                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                        ← Back to Users
                    </a>
                </div>
            </div>

            {{-- Body --}}
            <div class="card-body p-4">

                {{-- Roles --}}
                <div class="mb-4">
                    <h5 class="fw-semibold mb-3">Roles</h5>

                    @forelse($user->roles as $role)
                        <span class="badge bg-secondary me-2">
                            {{ ucfirst($role->name) }}
                        </span>
                    @empty
                        <span class="text-muted">No roles assigned</span>
                    @endforelse
                </div>

                {{-- Account Info --}}
                <div class="mb-4">
                    <h5 class="fw-semibold mb-3">Account Info</h5>

                    <div class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 border rounded-3 text-center">
                                <small class="text-muted">Registered</small>
                                <div class="fw-semibold">
                                    {{ $user->created_at->format('d M Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 border rounded-3 text-center">
                                <small class="text-muted">Last Updated</small>
                                <div class="fw-semibold">
                                    {{ $user->updated_at->format('d M Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 border rounded-3 text-center">
                                <small class="text-muted">Email</small>
                                <div class="fw-semibold">
                                    {{ $user->email }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 border rounded-3 text-center">
                                <small class="text-muted">Contact</small>
                                <div class="fw-semibold">
                                    {{ $user->contact_number ?? 'Not provided' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Statistics --}}
                <div>
                    <h5 class="fw-semibold mb-3">Statistics</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-4 border rounded-3 d-flex align-items-center gap-3">
                                <i class="bi bi-person-badge fs-3 text-primary"></i>
                                <div>
                                    <small class="text-muted">Roles</small>
                                    <div class="fw-bold fs-5">
                                        {{ $user->roles->count() }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-4 border rounded-3 d-flex align-items-center gap-3">
                                <i class="bi bi-ticket-perforated fs-3 text-success"></i>
                                <div>
                                    <small class="text-muted">Bookings</small>
                                    <div class="fw-bold fs-5">
                                        {{ $user->bookings->count() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
