@extends('backend::layouts.admin')

@push('title', 'Manage Roles')

@push('vite')
    @vite(['Modules/Backend/resources/assets/sass/users/index.scss', 'Modules/Backend/resources/assets/js/roles/index.js'])
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="ol-card radius-8px">
            <div class="ol-card-body my-3 py-12px px-20px">
                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                    <h4 class="title fs-16px mb-0">
                        <i class="bi bi-shield-lock-fill me-2 text-primary"></i>
                        {{ 'Roles & Permissions' }}
                    </h4>

                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('admin.roles.create') }}" class="btn ol-btn-primary d-flex align-items-center gap-2">
                            <i class="bi bi-plus-lg"></i>
                            <span>{{ 'Add New Role' }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="ol-card radius-8px">
            <div class="ol-card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle w-100" id="roles-table" data-url="{{ route('admin.roles.data') }}" data-search-placeholder="{{ 'Search roles...' }}">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ 'Role Name' }}</th>
                                <th>{{ 'Permissions' }}</th>
                                <th class="text-center">{{ 'Options' }}</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
