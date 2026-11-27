@extends('backend::layouts.admin')

@push('title', 'Dashboard')

@push('css')
    @vite('Modules/Backend/resources/assets/sass/dashboard.scss')
@endpush

@section('content')
<div class="modern-dashboard">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1 dashboard-title">Dashboard Overview</h4>
            <p class="text-muted mb-0 fs-14px">Welcome back, {{ auth()->user()->name }}.</p>
        </div>
    </div>

    <!-- Metrics Row -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card metric-card h-100 p-4">
                <div class="metric-icon-wrap">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="metric-value">{{ $metrics['total_users'] }}</div>
                <div class="metric-label">Total Users</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card metric-card h-100 p-4">
                <div class="metric-icon-wrap">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div class="metric-value">{{ $metrics['total_admins'] }}</div>
                <div class="metric-label">Admins</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card metric-card h-100 p-4">
                <div class="metric-icon-wrap">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div class="metric-value">{{ $metrics['total_customers'] }}</div>
                <div class="metric-label">Customers</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card metric-card h-100 p-4">
                <div class="metric-icon-wrap">
                    <i class="bi bi-calendar-plus-fill"></i>
                </div>
                <div class="metric-value">{{ $metrics['new_this_month'] }}</div>
                <div class="metric-label">New This Month</div>
            </div>
        </div>
    </div>
</div>
@endsection
