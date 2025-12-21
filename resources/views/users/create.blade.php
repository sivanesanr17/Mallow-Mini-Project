@extends('layouts.app')

@section('title', 'BlueBus | Create User')

@section('content')
    <div class="container py-4">

        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">

                        {{-- Header --}}
                        <div class="mb-4">
                            <h3 class="fw-bold mb-1">Create User</h3>
                            <p class="text-muted mb-0">Add a new user and assign roles</p>
                        </div>

                        <form method="POST" action="{{ route('users.store') }}">
                            @csrf

                            <div class="row g-3">

                                {{-- First Name --}}
                                <div class="col-md-6">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="first_name" value="{{ old('first_name') }}"
                                        class="form-control @error('first_name') is-invalid @enderror" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Last Name --}}
                                <div class="col-md-6">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" value="{{ old('last_name') }}"
                                        class="form-control @error('last_name') is-invalid @enderror" required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="col-12">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Contact --}}
                                <div class="col-md-6">
                                    <label class="form-label">Contact Number</label>
                                    <input type="text" name="contact_number" value="{{ old('contact_number') }}"
                                        class="form-control @error('contact_number') is-invalid @enderror">
                                    @error('contact_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Role --}}
                                <div class="col-md-6">
                                    <label class="form-label">Role</label>
                                    <select name="role" class="form-select @error('role') is-invalid @enderror">
                                        <option value="">Select role</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ old('role') == $role->id ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div class="col-md-6">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    {{-- Password Rules --}}
                                    <small class="text-muted">Password must contain:</small>
                                    <ul class="text-muted small mt-1 mb-0">
                                        <li>At least 8 characters long</li>
                                        <li>Include at least one uppercase letter</li>
                                        <li>Include at least one lowercase letter</li>
                                        <li>Include at least one number</li>
                                        <li>Include at least one special symbol</li>
                                    </ul>
                                </div>


                                {{-- Confirm Password --}}
                                <div class="col-md-6">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Create User
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
