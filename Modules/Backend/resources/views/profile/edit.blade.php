@extends('backend::layouts.admin')

@push('title', 'Profile Settings')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Profile Settings</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'Profile Settings' }}</h4>
        </div>
    </div>

    <!-- Main Content Area -->
    <form action="{{ route('admin.profile_update') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <!-- Left Side: Profile Preview Card -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm text-center p-4">
                    <div class="card-body">
                        <div class="position-relative d-inline-block mb-3">
                            <div class="border rounded-circle p-1 bg-white shadow-sm" style="width: 140px; height: 140px; overflow: hidden; margin: 0 auto;">
                                <img src="{{ getImage($user->image) }}"
                                     id="preview_image"
                                     class="rounded-circle img-fluid w-100 h-100"
                                     style="object-fit: cover;"
                                     alt="Avatar">
                            </div>
                            <label for="image_input" class="position-absolute d-flex align-items-center justify-content-center text-white rounded-circle shadow border border-white"
                                   style="width: 38px; height: 38px; bottom: 5px; right: 5px; cursor: pointer; background: var(--admin-primary-gradient, #0f766e); transition: transform 0.2s ease-in-out;"
                                   title="Change Photo"
                                   onmouseover="this.style.transform='scale(1.1)'"
                                   onmouseout="this.style.transform='scale(1)'">
                                <i class="bi bi-pencil-fill" style="font-size: 15px;"></i>
                            </label>
                            <input type="file" name="image" id="image_input" class="d-none" accept="image/*">
                        </div>

                        <h5 class="fw-bold mb-1" style="color: var(--admin-text);">{{ $user->name }}</h5>
                        <small class="text-muted d-block fs-12px mb-2">Allowed: JPG, PNG, WEBP (Max 2MB)</small>
                        @error('image')
                            <div class="text-danger small mb-3">{{ $message }}</div>
                        @enderror

                        <hr class="my-3">

                        <div class="text-start">
                            <div class="mb-2">
                                <small class="text-muted d-block">Email Address</small>
                                <span class="fw-semibold text-dark">{{ $user->email }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Account Created</small>
                                <span class="fw-semibold text-dark">{{ $user->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Edit Form -->
            <div class="col-lg-8">
                <div class="card shadow-sm p-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4 border-bottom pb-2" style="color: var(--admin-text);">
                            <i class="bi bi-person-fill me-2" style="color: var(--admin-primary, #0f766e);"></i>Personal Information
                        </h5>

                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control ol-form-control"
                                    value="{{ old('name', $user->name) }}" placeholder="Enter full name" required>
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control ol-form-control"
                                    value="{{ old('email', $user->email) }}" placeholder="Enter email address" required>
                                @error('email')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <h5 class="fw-bold mb-4 border-bottom pb-2 mt-3" style="color: var(--admin-text);">
                            <i class="bi bi-shield-lock-fill me-2 text-warning"></i>Security settings (Change Password)
                        </h5>

                        <div class="row">
                            <!-- Current Password -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label">Current Password</label>
                                <div class="input-group">
                                    <input type="password" name="current_password" class="form-control ol-form-control"
                                        placeholder="Enter current password if you want to change it">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" style="border-top-right-radius: 5px; border-bottom-right-radius: 5px;">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('current_password')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label">New Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" class="form-control ol-form-control"
                                        placeholder="Leave blank to keep current password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" style="border-top-right-radius: 5px; border-bottom-right-radius: 5px;">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label">Confirm New Password</label>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" class="form-control ol-form-control"
                                        placeholder="Re-enter new password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" style="border-top-right-radius: 5px; border-bottom-right-radius: 5px;">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn ol-btn-primary px-4">
                                <span>Save Profile Settings</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('js')
    @vite('Modules/Backend/resources/assets/js/profile/edit.js')
@endpush
