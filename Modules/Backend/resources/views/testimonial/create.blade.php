@extends('backend::layouts.admin')

@push('title', 'Create Testimonial')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.testimonial.index') }}">Testimonials</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ 'Create Testimonial' }}</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'Add new Testimonial' }}</h4>
        </div>
        <a href="{{ route('admin.testimonial.index') }}" class="btn ol-btn-primary d-flex align-items-center cg-10px">
            <i class="bi bi-arrow-left"></i>
            <span>{{ 'Back' }}</span>
        </a>
    </div>

    <div class="row mb-5">
        <div class="col-lg-12">
            <div class="ol-card p-4">
                <div class="ol-card-body">
                    @include('backend::testimonial.form')
                </div>
            </div>
        </div>
    </div>
@endsection
