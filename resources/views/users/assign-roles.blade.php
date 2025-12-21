@extends('layouts.app')

@section('title', 'BlueBus | Assign Roles')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card shadow-lg">
                    <div class="card-body p-5">

                        {{-- Header --}}
                        <div class="text-center mb-5">
                            <h3 class="fw-bold mb-3">Assign Roles</h3>
                            <h5 class="text-dark mb-2">{{ $user->first_name }} {{ $user->last_name }}</h5>
                            <p class="text-muted">{{ $user->email }}</p>
                            <hr class="mx-auto" style="width: 60px;">
                            <p class="text-muted small">Toggle roles to assign to this user</p>
                        </div>

                        <form method="POST" action="{{ route('users.roles.update', $user) }}">
                            @csrf
                            @method('PUT')

                            {{-- Form --}}
                            <div class="row g-3 mb-4">
                                @foreach ($roles as $role)
                                    <div class="col-12">
                                        <div
                                            class="form-check form-switch d-flex align-items-center justify-content-between p-3 border rounded">
                                            <div>
                                                <label class="form-check-label fw-medium" for="role_{{ $role->id }}">
                                                    {{ ucfirst($role->name) }}
                                                </label>
                                                @if ($role->description)
                                                    <p class="text-muted small mb-0 mt-1">{{ $role->description }}</p>
                                                @endif
                                            </div>
                                            <input class="form-check-input" type="checkbox" role="switch" name="roles[]"
                                                id="role_{{ $role->id }}" value="{{ $role->name }}"
                                                {{ $user->hasRole($role->name) ? 'checked' : '' }}
                                                style="width: 3em; height: 1.5em;">
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-4">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>Save Roles
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
