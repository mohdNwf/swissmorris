@extends('frontend::layouts.master')

@section('meta_title', $cms->meta_title ?: 'Contact Us')
@section('meta_description', $cms->meta_description)
@section('meta_keywords', $cms->meta_keywords)
@section('meta_canonical', request()->url())

@push('style')
    @vite(['Modules/Frontend/resources/assets/sass/contact-us/style.scss'])
@endpush

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    @if (recaptcha_enabled())
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    @vite('Modules/Frontend/resources/assets/js/contact/index.js')
@endpush

@php
    $socialLinks = $commonCms?->socialLinks() ?? [];
    $faqs = collect($cms->faqs ?? [])->filter(fn ($faq) => !empty($faq['question']));
    $phoneHref = $cms->phone_number ? preg_replace('/[^0-9+]/', '', $cms->phone_number) : null;
@endphp

{{-- With a banner image, it runs up behind the fixed header --}}
@section('body_class', $cms->hero_image ? 'has-hero' : '')

@section('content')
<div class="contact-page-wrapper">

    {{-- =========================================================================
         1. Hero
         ========================================================================= --}}
    @php $heroBanner = $cms->hero_image ? getImage($cms->hero_image) : null; @endphp
    <section class="contact-hero-section {{ $heroBanner ? 'hero-banner' : '' }}">
        @if ($heroBanner)
            <img src="{{ $heroBanner }}" alt="{{ $cms->hero_image_alt ?: '' }}" class="hero-banner__img" fetchpriority="high">
        @endif
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-8 col-xl-7">
                    <div class="contact-breadcrumb">
                        <a href="{{ route('frontend.home') }}" class="breadcrumb-link">Home</a>
                        <span class="breadcrumb-sep">/</span>
                        <span class="breadcrumb-active">Contact Us</span>
                    </div>

                    @if ($cms->hero_title)
                        <h1 class="contact-hero-title">{{ $cms->hero_title }}</h1>
                    @endif

                    @if ($cms->hero_description)
                        <div class="contact-hero-desc">{!! $cms->hero_description !!}</div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================================
         2. Contact Cards
         ========================================================================= --}}
    <section class="contact-cards-section">
        <div class="container">
            <div class="row g-4">
                <!-- Email -->
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            @if ($cms->email_icon)
                                <img src="{{ getImage($cms->email_icon) }}" alt="{{ $cms->email_icon_alt }}">
                            @else
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                            @endif
                        </div>
                        <div class="contact-info-body">
                            <h3 class="contact-info-title">{{ $cms->email_title }}</h3>
                            <p class="contact-info-desc">{{ $cms->email_description }}</p>
                            @if ($cms->email)
                                <div class="contact-info-value">{{ $cms->email }}</div>
                                <a href="mailto:{{ $cms->email }}" class="contact-info-link">
                                    Send an Email <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Phone -->
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            @if ($cms->phone_icon)
                                <img src="{{ getImage($cms->phone_icon) }}" alt="{{ $cms->phone_icon_alt }}">
                            @else
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                            @endif
                        </div>
                        <div class="contact-info-body">
                            <h3 class="contact-info-title">{{ $cms->phone_title }}</h3>
                            <p class="contact-info-desc">{{ $cms->phone_description }}</p>
                            @if ($cms->phone_number)
                                <div class="contact-info-value">{{ $cms->phone_number }}</div>
                                <a href="tel:{{ $phoneHref }}" class="contact-info-link">
                                    Call Us <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Office -->
                <div class="col-lg-4 col-md-12">
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            @if ($cms->address_icon)
                                <img src="{{ getImage($cms->address_icon) }}" alt="{{ $cms->address_icon_alt }}">
                            @else
                                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                            @endif
                        </div>
                        <div class="contact-info-body">
                            <h3 class="contact-info-title">{{ $cms->address_title }}</h3>
                            <p class="contact-info-desc">{{ $cms->address_description }}</p>
                            @if ($cms->location)
                                <div class="contact-info-value">{{ $cms->location }}</div>
                                <a href="{{ $cms->directionsUrl() }}" target="_blank" rel="noopener noreferrer"
                                    class="contact-info-link">
                                    Get Directions <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================================
         3. Form + Quick Answers + Social
         ========================================================================= --}}
    <section class="contact-form-section">
        <div class="container">
            <div class="row g-4">
                <!-- Form -->
                <div class="col-lg-7">
                    <div class="contact-form-card">
                        @if ($cms->form_pretitle)
                            <span class="contact-form-pretitle">{{ $cms->form_pretitle }}</span>
                        @endif
                        @if ($cms->form_title)
                            <h2 class="contact-form-title">{{ $cms->form_title }}</h2>
                        @endif
                        @if ($cms->form_subtitle)
                            <p class="contact-form-subtitle">{{ $cms->form_subtitle }}</p>
                        @endif

                        <form action="{{ route('frontend.contact_us.store') }}" method="POST" id="contactForm"
                            class="contact-form" novalidate>
                            @csrf
                            <x-honeypot />

                            @if ($product)
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="contact-product-enquiry">
                                    <img src="{{ $product->thumbnail_image ? getImage($product->thumbnail_image) : asset('assets/images/default/no-image.png') }}"
                                        alt="{{ $product->thumbnail_image_alt ?: $product->name }}">
                                    <div>
                                        <span class="contact-product-enquiry__label">Enquiring about</span>
                                        <strong>{{ trim(($product->brand->title ?? '') . ' ' . $product->name) }}</strong>
                                        @if ($product->reference_number)
                                            <span class="contact-product-enquiry__ref">Ref: {{ $product->reference_number }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('frontend.contact_us.index') }}" class="contact-product-enquiry__remove" aria-label="Remove watch" title="Remove">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                </div>
                            @endif

                            <div class="row g-3 g-md-4">
                                <div class="col-md-6">
                                    <label for="contact_name" class="contact-label">Full Name <span class="req">*</span></label>
                                    <input type="text" id="contact_name" name="name"
                                        class="contact-input @error('name') is-invalid @enderror"
                                        placeholder="Enter your full name" value="{{ old('name') }}" autocomplete="name">
                                    @error('name')
                                        <div class="contact-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="contact_email" class="contact-label">Email Address <span class="req">*</span></label>
                                    <input type="email" id="contact_email" name="email"
                                        class="contact-input @error('email') is-invalid @enderror"
                                        placeholder="Enter your email address" value="{{ old('email') }}" autocomplete="email">
                                    @error('email')
                                        <div class="contact-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="contact_phone" class="contact-label">Phone Number <span class="req">*</span></label>
                                    <input type="tel" id="contact_phone" name="phone"
                                        class="contact-input @error('phone') is-invalid @enderror"
                                        placeholder="Enter your phone number" value="{{ old('phone') }}"
                                        inputmode="numeric" autocomplete="tel">
                                    <input type="hidden" name="country_code" id="contact_country_code"
                                        value="{{ old('country_code', '91') }}">
                                    @error('phone')
                                        <div class="contact-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="contact_topic" class="contact-label">I'm contacting about</label>
                                    <select id="contact_topic" name="topic"
                                        class="contact-input contact-select @error('topic') is-invalid @enderror">
                                        @php $selectedTopic = old('topic', $product ? 'Price Enquiry' : ''); @endphp
                                        <option value="" {{ $selectedTopic ? '' : 'selected' }}>Select a topic</option>
                                        @foreach ($topics as $topic)
                                            <option value="{{ $topic }}" {{ $selectedTopic === $topic ? 'selected' : '' }}>{{ $topic }}</option>
                                        @endforeach
                                    </select>
                                    @error('topic')
                                        <div class="contact-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="contact_message" class="contact-label">Message</label>
                                    <textarea id="contact_message" name="message" rows="4"
                                        class="contact-input contact-textarea @error('message') is-invalid @enderror"
                                        placeholder="Tell us how we can help...">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="contact-error">{{ $message }}</div>
                                    @enderror
                                    @error('product_id')
                                        <div class="contact-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                @if (recaptcha_enabled())
                                    <div class="col-12">
                                        <div class="g-recaptcha" data-sitekey="{{ get_setting('recaptcha_site_key') }}"></div>
                                        @error('g-recaptcha-response')
                                            <div class="contact-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif

                                <div class="col-12">
                                    <button type="submit" class="contact-submit-btn">
                                        {{ $cms->form_button_text ?: 'Send Message' }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-5">
                    @if ($faqs->isNotEmpty())
                        <div class="contact-faq-card">
                            @if ($cms->faq_title)
                                <h3 class="contact-faq-title">{{ $cms->faq_title }}</h3>
                            @endif
                            @if ($cms->faq_subtitle)
                                <p class="contact-faq-subtitle">{{ $cms->faq_subtitle }}</p>
                            @endif

                            <div class="contact-faq-list" id="contactFaqAccordion">
                                @foreach ($faqs->values() as $i => $faq)
                                    @php $isOpen = $i === 0; @endphp
                                    <div class="contact-faq-item">
                                        <button type="button" class="contact-faq-toggle {{ $isOpen ? '' : 'collapsed' }}"
                                            data-bs-toggle="collapse" data-bs-target="#contactFaq{{ $i }}"
                                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="contactFaq{{ $i }}">
                                            <span class="contact-faq-icon">
                                                <i class="bi bi-question-circle" aria-hidden="true"></i>
                                            </span>
                                            <span class="contact-faq-item-title">{{ $faq['question'] }}</span>
                                            <i class="bi bi-chevron-down contact-faq-chevron" aria-hidden="true"></i>
                                        </button>
                                        @if (!empty($faq['answer']))
                                            <div id="contactFaq{{ $i }}" class="collapse {{ $isOpen ? 'show' : '' }}"
                                                data-bs-parent="#contactFaqAccordion">
                                                <div class="contact-faq-item-desc">{!! $faq['answer'] !!}</div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (count($socialLinks) > 0)
                        <div class="contact-social-card">
                            @if ($cms->social_title)
                                <h3 class="contact-social-title">{{ $cms->social_title }}</h3>
                            @endif
                            @if ($cms->social_description)
                                <p class="contact-social-desc">{{ $cms->social_description }}</p>
                            @endif
                            @if ($cms->support_hours)
                                <div class="contact-social-hours">
                                    <i class="bi bi-clock" aria-hidden="true"></i>
                                    <span>{{ $cms->support_hours }}</span>
                                </div>
                            @endif
                            <ul class="contact-social-list">
                                @foreach ($socialLinks as $social)
                                    <li>
                                        <a href="{{ $social['link'] }}" target="_blank" rel="noopener noreferrer"
                                            class="contact-social-btn" aria-label="{{ $social['name'] }}"
                                            title="{{ $social['name'] }}">
                                            @if ($social['image'])
                                                <img src="{{ $social['image'] }}" alt="{{ $social['alt'] }}" class="contact-social-img">
                                            @else
                                                <i class="{{ $social['icon'] }}" aria-hidden="true"></i>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
