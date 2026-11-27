@extends('backend::layouts.admin')

@push('title', 'Products')

@push('vite')
    @vite(['Modules/Backend/resources/assets/sass/users/index.scss', 'Modules/Backend/resources/assets/js/product/index.js'])
@endpush

@section('content')
    <div class="ol-card radius-8px" style="overflow: visible;">
        <div class="ol-card-body my-3 py-12px px-20px" style="overflow: visible;">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px mb-0">
                    <i class="bi bi-smartwatch me-2 text-primary"></i>
                    {{ 'Manage Products' }}
                </h4>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="dropdown">
                        <button class="btn ol-btn-primary dropdown-toggle d-flex align-items-center gap-2" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                            <i class="bi bi-funnel"></i>
                            {{ 'Filter' }}
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-3 shadow" aria-labelledby="filterDropdown" style="width: 280px;">
                            <div class="mb-3">
                                <label class="form-label" for="filter_brand_id">{{ 'Brand' }}</label>
                                <select class="form-select ol-form-control" id="filter_brand_id">
                                    <option value="all">{{ 'All Brands' }}</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}">{{ \Illuminate\Support\Str::limit($brand->title, 40) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="filter_gender">{{ 'Gender' }}</label>
                                <select class="form-select ol-form-control" id="filter_gender">
                                    <option value="all">{{ 'All' }}</option>
                                    @foreach (\App\Models\Product::GENDERS as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="filter_stock_status">{{ 'Stock' }}</label>
                                <select class="form-select ol-form-control" id="filter_stock_status">
                                    <option value="all">{{ 'All' }}</option>
                                    @foreach (\App\Models\Product::STOCK_STATUSES as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="filter_featured">{{ 'Featured' }}</label>
                                <select class="form-select ol-form-control" id="filter_featured">
                                    <option value="all">{{ 'All' }}</option>
                                    <option value="1">{{ 'Featured only' }}</option>
                                    <option value="0">{{ 'Not featured' }}</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="filter_status">{{ 'Status' }}</label>
                                <select class="form-select ol-form-control" id="filter_status">
                                    <option value="all">{{ 'All Status' }}</option>
                                    <option value="active">{{ 'Active' }}</option>
                                    <option value="inactive">{{ 'Inactive' }}</option>
                                </select>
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

                    @can('create_products')
                        <a href="{{ route('admin.product.create') }}" class="btn ol-btn-primary d-flex align-items-center gap-2">
                            <i class="bi bi-plus-lg"></i>
                            <span>{{ 'Add New Product' }}</span>
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="ol-card radius-8px mt-3">
        <div class="ol-card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle w-100" id="product-table" data-url="{{ route('admin.product.data') }}">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ 'Image' }}</th>
                            <th>{{ 'Name' }}</th>
                            <th>{{ 'Brand' }}</th>
                            <th>{{ 'Gender' }}</th>
                            <th>{{ 'Price' }}</th>
                            <th>{{ 'Stock' }}</th>
                            <th>{{ 'Status' }}</th>
                            <th class="text-center">{{ 'Action' }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection
