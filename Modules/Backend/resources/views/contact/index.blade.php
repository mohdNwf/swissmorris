@extends('backend::layouts.admin')

@push('title', 'Enquiries')

@push('vite')
    @vite(['Modules/Backend/resources/assets/sass/users/index.scss'])
@endpush

@section('content')
    <div class="ol-card radius-8px" style="overflow: visible;">
        <div class="ol-card-body my-3 py-12px px-20px" style="overflow: visible;">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px mb-0">
                    <i class="bi bi-envelope me-2 text-primary"></i>
                    {{ 'Enquiries' }}
                </h4>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <a href="{{ route('admin.contact.csv') }}" id="export-link" data-export-url="{{ route('admin.contact.csv') }}" class="btn ol-btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-arrow-down"></i>
                        {{ 'Export CSV' }}
                    </a>

                    <div class="dropdown">
                        <button class="btn ol-btn-primary dropdown-toggle d-flex align-items-center gap-2" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                            <i class="bi bi-funnel"></i>
                            {{ 'Filter' }}
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-3 shadow" aria-labelledby="filterDropdown" style="width: 500px; max-width: 90vw;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="email-filter">{{ 'Email' }}</label>
                                    <input type="text" id="email-filter" class="form-control ol-form-control" placeholder="{{ 'Enter email' }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="phone-filter">{{ 'Phone Number' }}</label>
                                    <input type="text" id="phone-filter" class="form-control ol-form-control" placeholder="{{ 'Enter phone number' }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="date-from-filter">{{ 'Date From' }}</label>
                                    <input type="date" id="date-from-filter" class="form-control ol-form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="date-to-filter">{{ 'Date To' }}</label>
                                    <input type="date" id="date-to-filter" class="form-control ol-form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="topic-filter">{{ 'Topic' }}</label>
                                    <select id="topic-filter" class="form-select ol-form-control">
                                        <option value="">{{ 'All Topics' }}</option>
                                        @foreach ($topics as $topic)
                                            <option value="{{ $topic }}">{{ $topic }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="user-type-filter">{{ 'Guest / Registered' }}</label>
                                    <select id="user-type-filter" class="form-select ol-form-control">
                                        <option value="">{{ 'All' }}</option>
                                        <option value="guest">{{ 'Guest' }}</option>
                                        <option value="registered">{{ 'Registered' }}</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="read-filter">{{ 'Read Status' }}</label>
                                    <select id="read-filter" class="form-select ol-form-control">
                                        <option value="">{{ 'All' }}</option>
                                        <option value="0">{{ 'Unread' }}</option>
                                        <option value="1">{{ 'Read' }}</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="replied-filter">{{ 'Reply Status' }}</label>
                                    <select id="replied-filter" class="form-select ol-form-control">
                                        <option value="">{{ 'All' }}</option>
                                        <option value="0">{{ 'Pending' }}</option>
                                        <option value="1">{{ 'Replied' }}</option>
                                    </select>
                                </div>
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
                </div>
            </div>
        </div>
    </div>

    <div class="ol-card radius-8px mt-3">
        <div class="ol-card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle w-100" id="contacts-table" data-url="{{ route('admin.contacts.data') }}">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ 'Name' }}</th>
                            <th>{{ 'Contact' }}</th>
                            <th>{{ 'Topic / Watch' }}</th>
                            <th>{{ 'Date' }}</th>
                            <th class="text-center">{{ 'Action' }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('js')
    @vite(['Modules/Backend/resources/assets/js/contact/index.js'])
@endpush
