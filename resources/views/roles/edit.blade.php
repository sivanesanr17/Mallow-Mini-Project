@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    
                    {{-- Header --}}
                    <div class="text-center mb-5">
                        <h3 class="fw-bold mb-3">Edit Role</h3>
                        <h5 class="text-dark mb-2">{{ ucfirst($role->name) }}</h5>
                        @if($role->description)
                        <p class="text-muted mb-0">{{ $role->description }}</p>
                        @endif
                        <hr class="mx-auto" style="width: 60px;">
                        <p class="text-muted small">Update role name and toggle permissions</p>
                    </div>

                    <form method="POST" action="{{ route('roles.update', $role) }}">
                        @csrf
                        @method('PUT')

                        {{-- Role Name --}}
                        <div class="mb-4">
                            <label for="name" class="form-label fw-medium">Role Name</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $role->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Permissions --}}
                        <div class="row g-3 mb-4">
                            @foreach($permissions as $permission)
                            <div class="col-12">
                                <div class="form-check form-switch d-flex align-items-center justify-content-between p-3 border rounded">
                                    <div>
                                        <label class="form-check-label fw-medium" for="permission_{{ $permission->id }}">
                                            {{ ucfirst($permission->name) }}
                                        </label>
                                    </div>
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           role="switch"
                                           name="permissions[]" 
                                           id="permission_{{ $permission->id }}" 
                                           value="{{ $permission->id }}" 
                                           {{ (old('permissions') && in_array($permission->id, old('permissions'))) 
                                               || (!old('permissions') && $role->permissions->contains($permission->id)) 
                                               ? 'checked' : '' }}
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
                                <i class="fas fa-save me-2"></i>Update Role
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
