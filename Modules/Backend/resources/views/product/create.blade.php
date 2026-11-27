@extends('backend::layouts.admin')

@push('title', 'Create Product')

@push('vite')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @vite(['Modules/Backend/resources/assets/sass/product/form.scss'])
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.product.index') }}">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ 'Create Product' }}</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'Add new Product' }}</h4>
        </div>
        <a href="{{ route('admin.product.index') }}" class="btn ol-btn-primary d-flex align-items-center cg-10px">
            <i class="bi bi-arrow-left"></i>
            <span>{{ 'Back' }}</span>
        </a>
    </div>

    <div class="row mb-5">
        <div class="col-lg-12">
            <div class="ol-card p-4">
                <div class="ol-card-body">
                    @include('backend::product.form')
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @vite(['Modules/Backend/resources/assets/js/product/form.js'])
@endpush
