@extends('backend::layouts.admin')

@push('title', 'Admin Manager')

@push('vite')
    @vite(['Modules/Backend/resources/assets/sass/users/index.scss'])
    @vite(['Modules/Backend/resources/assets/js/users/admin.js'])
@endpush

@section('content')
    <div class="ol-card radius-8px" style="overflow: visible;">
        <div class="ol-card-body my-3 py-12px px-20px" style="overflow: visible;">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px mb-0">
                    <i class="bi bi-person-badge-fill me-2 text-primary"></i>
                    {{ 'Manage Admins' }}
                </h4>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="dropdown">
                        <button class="btn ol-btn-primary dropdown-toggle d-flex align-items-center gap-2" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                            <i class="bi bi-funnel"></i>
                            {{ 'Filter' }}
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-3 shadow" aria-labelledby="filterDropdown" style="width: 250px;">
                            <div class="mb-3">
                                <label class="form-label">{{ 'Status' }}</label>
                                <select class="form-select ol-form-control" id="filter_status">
                                    <option value="all">{{ 'All Status' }}</option>
                                    <option value="1">{{ 'Active' }}</option>
                                    <option value="0">{{ 'Inactive' }}</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ 'Role' }}</label>
                                <select class="form-select ol-form-control" id="filter_role">
                                    <option value="all">{{ 'All Roles' }}</option>
                                    @foreach(\Spatie\Permission\Models\Role::where('guard_name', 'web')->get() as $role)
                                        <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ 'Email' }}</label>
                                <input type="text" class="form-control ol-form-control" id="filter_email" placeholder="{{ 'Search Email' }}">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" id="clear-filters" class="btn btn-outline-secondary flex-fill d-none">
                                    <i class="bi bi-x-lg"></i> {{ 'Reset' }}
                                </button>
                                <button type="button" id="apply-filters" class="btn ol-btn-primary flex-fill">
                                    <i class="bi bi-check2"></i> {{ 'Apply' }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('admin.admins.create') }}" class="btn ol-btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-plus-lg"></i>
                        <span>{{ 'Add New Admin' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="ol-card radius-8px mt-3" style="overflow: visible;">
        <div class="ol-card-body p-4" style="overflow: visible;">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle w-100" id="admin-users-table" data-url="{{ route('admin.admins.data') }}">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ 'Name' }}</th>
                            <th>{{ 'Email' }}</th>
                            <th>{{ 'Role' }}</th>
                            <th>{{ 'Status' }}</th>
                            <th class="text-center">{{ 'Action' }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection
