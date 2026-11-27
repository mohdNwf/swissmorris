@extends('backend::layouts.admin')

@push('title', 'Edit Admin')

@push('vite')
    @vite(['Modules/Backend/resources/assets/js/users/edit.js', 'Modules/Backend/resources/assets/js/users/phone.js'])
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.admins.index') }}">Admins</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ 'Edit Admin' }}</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">
                {{ 'Edit Admin' }}
            </h4>
        </div>
        <a href="{{ route('admin.admins.index') }}"
            class="btn ol-btn-primary d-flex align-items-center cg-10px">
            <i class="bi bi-arrow-left"></i>
            <span>{{ 'Back' }}</span>
        </a>
    </div>

    <div class="row mb-5">
        <div class="col-lg-12">
            <div class="ol-card p-4">
                <div class="ol-card-body">
                    <form action="{{ route('admin.admins.update', ['id' => encrypt($admin->id ?? $user->id)]) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="eForm-layouts">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label ol-form-label" for="name">{{ 'Name' }}<span class="text-danger ms-1">*</span></label>
                                    <input type="text" name="name" class="form-control ol-form-control" id="name" value="{{ old('name', $admin->name ?? $user->name ?? '') }}" placeholder="{{ 'Enter Name' }}">
                                    @error('name')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label ol-form-label" for="address">{{ 'Address' }}</label>
                                    <textarea name="address" class="form-control ol-form-control" id="address" rows="3" maxlength="500" placeholder="{{ 'Enter Address' }}">{{ old('address', $admin->address ?? $user->address ?? '') }}</textarea>
                                    @error('address')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label ol-form-label" for="email">{{ 'Email' }}<span class="text-danger ms-1">*</span></label>
                                    <input type="email" name="email" class="form-control ol-form-control" id="email" value="{{ old('email', $admin->email ?? $user->email ?? '') }}" placeholder="{{ 'Enter Email' }}">
                                    @error('email')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label ol-form-label">{{ 'Status' }}<span class="text-danger ms-1">*</span></label>
                                    @php $status = $admin->status ?? $user->status ?? 1; @endphp
                                    <div class="d-flex align-items-center mt-1">
                                        <input type="hidden" name="status" value="0">
                                        <label class="status-pill-toggle">
                                            <input type="checkbox" name="status" value="1" id="status" {{ old('status', $status) == 1 ? 'checked' : '' }}>
                                            <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span>
                                        </label>
                                    </div>
                                    @error('status')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label ol-form-label" for="password">{{ 'Password' }}</label>
                                    <div class="input-group">
                                        <input type="password" name="password" class="form-control ol-form-control" id="password" placeholder="{{ 'Leave blank to keep current password' }}">
                                        <button class="btn" type="button" onclick="togglePasswordVisibility('password', this)" style="border: 1px solid #ced4da; border-left: none; background: #fff; color: #495057;">
                                            <i class="bi bi-eye-slash"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="role_id" class="form-label ol-form-label">{{ 'Role' }}<span class="text-danger ms-1">*</span></label>
                                    @php $userRole = $admin->roles->first(); @endphp
                                    <select class="form-control ol-select2" data-toggle="select2" name="role_id" id="role_id">
                                        <option value="">{{ 'Select Role' }}</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" @if($userRole && $userRole->id == $role->id) selected @endif>{{ ucfirst($role->name) }}</option>
                                        @endforeach
                                    </select>
                                    @error('role_id')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label ol-form-label" for="phone">{{ 'Phone Number' }}</label>
                                    <div>
                                        <input type="tel" name="phone" class="form-control ol-form-control" id="phone" value="{{ old('phone', $admin->phone ?? $user->phone ?? '') }}" placeholder="{{ 'Enter Phone Number' }}" inputmode="numeric" autocomplete="tel">
                                    </div>
                                    <input type="hidden" name="country_code" id="country_code" value="{{ old('country_code', $admin->country_code ?? $user->country_code ?? '') }}">
                                    @error('phone')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                    @error('country_code')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="photo" class="form-label ol-form-label">{{ 'User image' }}</label>
                                    @php
                                        $userPhoto = $admin->photo ?? $user->photo ?? null;
                                    @endphp
                                    @include('backend::components.upload-field', ['upload' => [
                                        'name' => 'photo',
                                        'path' => $userPhoto,
                                        'title' => 'User Image',
                                        'types' => 'jpg,jpeg,png,gif,svg,webp',
                                        'maxKb' => 2048,
                                        'hint' => 'Recommended: 30 × 30 px',
                                    ]])
                                    @error('photo')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <!-- Empty space to align Alt field correctly on the right -->
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label ol-form-label" for="alt">{{ 'Image Alt' }}</label>
                                    <input type="text" name="alt" class="form-control ol-form-control" id="alt" value="{{ old('alt', $admin->alt ?? $user->alt ?? '') }}" placeholder="{{ 'Enter Image Alt' }}">
                                    @error('alt')
                                        <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="pt-3">
                                <button type="submit" id="saveButton" class="btn ol-btn-primary float-end">{{ 'Update' }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


