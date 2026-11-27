@extends('backend::layouts.admin')

@push('title', 'Testimonials')

@push('vite')
    @vite(['Modules/Backend/resources/assets/sass/users/index.scss', 'Modules/Backend/resources/assets/js/testimonial/index.js'])
@endpush

@section('content')
    <div class="ol-card radius-8px" style="overflow: visible;">
        <div class="ol-card-body my-3 py-12px px-20px" style="overflow: visible;">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px mb-0">
                    <i class="bi bi-chat-square-quote me-2 text-primary"></i>
                    {{ 'Manage Testimonials' }}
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
                            <div class="mb-3">
                                <label class="form-label" for="filter_rating">{{ 'Rating' }}</label>
                                <select class="form-select ol-form-control" id="filter_rating">
                                    <option value="all">{{ 'All Ratings' }}</option>
                                    @for ($star = 5; $star >= 1; $star--)
                                        <option value="{{ $star }}">{{ str_repeat('★', $star) . str_repeat('☆', 5 - $star) }} ({{ $star }} {{ $star === 1 ? 'Star' : 'Stars' }})</option>
                                    @endfor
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

                    @can('create_testimonials')
                        <a href="{{ route('admin.testimonial.create') }}" class="btn ol-btn-primary d-flex align-items-center gap-2">
                            <i class="bi bi-plus-lg"></i>
                            <span>{{ 'Add New Testimonial' }}</span>
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="ol-card radius-8px mt-3">
        <div class="ol-card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle w-100" id="testimonial-table" data-url="{{ route('admin.testimonial.data') }}">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ 'Customer' }}</th>
                            <th>{{ 'Rating' }}</th>
                            <th>{{ 'Feedback' }}</th>
                            <th>{{ 'Status' }}</th>
                            <th class="text-center">{{ 'Action' }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection
