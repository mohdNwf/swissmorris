@extends('backend::layouts.admin')

@push('title', 'Create Role')

@push('vite')
    @vite(['Modules/Backend/resources/assets/js/roles/create.js'])
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ 'Create Role' }}</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">
                {{ 'Add new Role' }}
            </h4>
        </div>
        <a href="{{ route('admin.roles.index') }}"
            class="btn ol-btn-primary d-flex align-items-center cg-10px">
            <i class="bi bi-arrow-left"></i>
            <span>{{ 'Back' }}</span>
        </a>
    </div>

<div class="row mt-4">
    <div class="col-12">
        <div class="ol-card radius-8px">
            <div class="ol-card-body">
                <form action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf

                    <div class="form-group mb-4">
                        <label for="name" class="form-label fw-bold">{{ 'Role Name' }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="{{ 'e.g. Instructor' }}" maxlength="100" required>
                        @error('name')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-3 mt-5 pb-2 border-bottom">
                        <h5 class="fw-bold mb-0">{{ 'Assign Permissions' }}</h5>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="select_all_permissions">
                            <label class="form-check-label fw-bold text-primary" for="select_all_permissions">
                                {{ 'Select All' }}
                            </label>
                        </div>
                    </div>

                    @php
                        $groupedPermissions = $permissions->groupBy('group_name');
                    @endphp

                    <div class="row g-4">
                        @foreach($groupedPermissions as $groupName => $groupPermissions)
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="card h-100 border-0 shadow-sm" style="background: #f8fafc; border-radius: 12px;">
                                    <div class="card-header bg-transparent border-bottom px-4 py-3">
                                        <div class="form-check">
                                            <input class="form-check-input group-checkbox" type="checkbox" id="group_{{ Str::slug($groupName) }}">
                                            <label class="form-check-label fw-bold text-dark" for="group_{{ Str::slug($groupName) }}">
                                                {{ $groupName ?: 'General' }}
                                            </label>
                                        </div>
                                    </div>
                                    <div class="card-body px-4 py-3">
                                        <div class="d-flex flex-column gap-2">
                                            @foreach($groupPermissions as $permission)
                                                <div class="form-check">
                                                    <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}" data-group="group_{{ Str::slug($groupName) }}">
                                                    <label class="form-check-label text-muted" for="perm_{{ $permission->id }}">
                                                        {{ $permission->label ?: $permission->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 text-end">
                        <button type="submit" class="btn ol-btn-primary px-5 py-2">
                            {{ 'Submit' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
