@extends('layouts.app')

@section('title', 'BlueBus | Create Role')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card shadow-lg">
                    <div class="card-body p-5">

                        {{-- Header --}}
                        <div class="text-center mb-5">
                            <h3 class="fw-bold mb-3">Create Role</h3>
                            <p class="text-muted small">Enter the role name and select permissions</p>
                            <hr class="mx-auto" style="width: 60px;">
                        </div>

                        <form method="POST" action="{{ route('roles.store') }}">
                            @csrf

                            {{-- Role Name --}}
                            <div class="mb-4">
                                <label for="name" class="form-label fw-medium">Role Name</label>
                                <input id="name" type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                    required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Permissions --}}
                            <div class="row g-3 mb-4">
                                @foreach ($permissions as $permission)
                                    <div class="col-12">
                                        <div
                                            class="form-check form-switch d-flex align-items-center justify-content-between p-3 border rounded">
                                            <label class="form-check-label fw-medium"
                                                for="permission_{{ $permission->id }}">
                                                {{ ucfirst($permission->name) }}
                                            </label>
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                name="permissions[]" id="permission_{{ $permission->id }}"
                                                value="{{ $permission->id }}" @checked(in_array($permission->id, old('permissions', [])))
                                                style="width: 3em; height: 1.5em;">
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                                <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary px-4">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>Create Role
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
