@extends('backend::layouts.admin')

@push('title', 'Product Attributes')

@push('vite')
    @vite(['Modules/Backend/resources/assets/sass/users/index.scss', 'Modules/Backend/resources/assets/js/attribute/index.js'])
@endpush

@section('content')
    <div class="ol-card radius-8px" style="overflow: visible;">
        <div class="ol-card-body my-3 py-12px px-20px" style="overflow: visible;">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px mb-0">
                    <i class="bi bi-sliders2 me-2 text-primary"></i>
                    {{ 'Product Attributes' }}
                    <span class="text-muted fw-normal">/ {{ $attribute->name }}</span>
                    @if ($attribute->is_multiple)
                        <span class="badge bg-light text-dark border ms-1 fw-normal">{{ 'Multiple per product' }}</span>
                    @endif
                </h4>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="dropdown">
                        <button class="btn ol-btn-primary dropdown-toggle d-flex align-items-center gap-2" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                            <i class="bi bi-funnel"></i>
                            {{ 'Filter' }}
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-3 shadow" aria-labelledby="filterDropdown" style="width: 250px;">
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

                    @can('create_attributes')
                    <a href="javascript:void(0);" onclick="ajaxModal('{{ route('admin.attribute.create', $attribute->code) }}', '{{ 'Add ' . e($attribute->name) . ' Value' }}', '')" class="btn ol-btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-plus-lg"></i>
                        <span>{{ 'Add New Value' }}</span>
                    </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3 g-3">
        {{-- Attribute list --}}
        <div class="col-lg-3">
            <div class="ol-card radius-8px">
                <div class="ol-card-body p-2">
                    <div class="list-group list-group-flush">
                        @foreach ($attributes as $item)
                            <a href="{{ route('admin.attribute.index', $item->code) }}"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 rounded-2 {{ $item->id === $attribute->id ? 'active' : '' }}">
                                <span>{{ $item->name }}</span>
                                <span class="badge rounded-pill {{ $item->id === $attribute->id ? 'bg-white text-dark' : 'bg-light text-dark border' }}">{{ $item->values_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Values of the selected attribute --}}
        <div class="col-lg-9">
            <div class="ol-card radius-8px">
                <div class="ol-card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle w-100" id="attribute-value-table"
                            data-url="{{ route('admin.attribute.data', $attribute->code) }}"
                            data-sort-url="{{ route('admin.attribute.sort', $attribute->code) }}">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ 'Value' }}</th>
                                    <th>{{ 'Products' }}</th>
                                    <th>{{ 'Sort Order' }}</th>
                                    <th>{{ 'Status' }}</th>
                                    <th class="text-center">{{ 'Action' }}</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <small class="text-muted"><i class="bi bi-arrows-move me-1"></i>Drag rows to change the order shown in the product form and the shop filters.</small>
                </div>
            </div>
        </div>
    </div>
@endsection
