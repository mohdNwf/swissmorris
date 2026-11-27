@extends('backend::layouts.admin')

@push('title', 'Contact Us CMS')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">CMS Pages</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'Contact Us CMS' }}</h4>
        </div>
    </div>

    <!-- Start Admin area -->
    <div class="ol-card p-4">
        <div class="ol-card-body">
            <form action="{{ route('admin.contact_us_cms_update', ['id' => encrypt($cms->id)]) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="cms-tab-nav mb-4" id="myv-pills-tab" role="tablist">
                    <button class="nav-link active" id="v-pills-hero-tab" data-bs-toggle="pill" data-bs-target="#v-pills-hero"
                        type="button" role="tab" aria-controls="v-pills-hero" aria-selected="true">
                        <span class="tab-icon"><i class="bi bi-image"></i></span>
                        <span>{{ 'Hero' }}</span>
                    </button>
                    <button class="nav-link" id="v-pills-cards-tab" data-bs-toggle="pill" data-bs-target="#v-pills-cards"
                        type="button" role="tab" aria-controls="v-pills-cards" aria-selected="false">
                        <span class="tab-icon"><i class="bi bi-person-lines-fill"></i></span>
                        <span>{{ 'Contact Cards' }}</span>
                    </button>
                    <button class="nav-link" id="v-pills-form-tab" data-bs-toggle="pill" data-bs-target="#v-pills-form"
                        type="button" role="tab" aria-controls="v-pills-form" aria-selected="false">
                        <span class="tab-icon"><i class="bi bi-ui-checks"></i></span>
                        <span>{{ 'Contact Form' }}</span>
                    </button>
                    <button class="nav-link" id="v-pills-faq-tab" data-bs-toggle="pill" data-bs-target="#v-pills-faq"
                        type="button" role="tab" aria-controls="v-pills-faq" aria-selected="false">
                        <span class="tab-icon"><i class="bi bi-question-circle"></i></span>
                        <span>{{ 'Quick Answers' }}</span>
                    </button>
                    <button class="nav-link" id="v-pills-social-tab" data-bs-toggle="pill" data-bs-target="#v-pills-social"
                        type="button" role="tab" aria-controls="v-pills-social" aria-selected="false">
                        <span class="tab-icon"><i class="bi bi-share"></i></span>
                        <span>{{ 'Support Panel' }}</span>
                    </button>
                </div>

                <div class="tab-content w-100" id="myv-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-pills-hero" role="tabpanel" aria-labelledby="v-pills-hero-tab" tabindex="0">
                        @include('backend::cms.contact-us.hero')
                    </div>
                    <div class="tab-pane fade" id="v-pills-cards" role="tabpanel" aria-labelledby="v-pills-cards-tab" tabindex="0">
                        @include('backend::cms.contact-us.cards')
                    </div>
                    <div class="tab-pane fade" id="v-pills-form" role="tabpanel" aria-labelledby="v-pills-form-tab" tabindex="0">
                        @include('backend::cms.contact-us.form')
                    </div>
                    <div class="tab-pane fade" id="v-pills-faq" role="tabpanel" aria-labelledby="v-pills-faq-tab" tabindex="0">
                        @include('backend::cms.contact-us.faq')
                    </div>
                    <div class="tab-pane fade" id="v-pills-social" role="tabpanel" aria-labelledby="v-pills-social-tab" tabindex="0">
                        @include('backend::cms.contact-us.social')
                    </div>

                    @include('backend::cms.partials.seo')

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn ol-btn-primary">
                            <i class="bi bi-check2 me-1"></i> {{ 'Save Changes' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    @vite(['Modules/Backend/resources/assets/js/cms/contact.js'])
@endpush
