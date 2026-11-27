@extends('backend::layouts.admin')

@push('title', 'System Settings')

@php
    // Open the tab that holds the first validation error
    $activeTab = match (true) {
        $errors->hasAny(['admin_sidebar_logo', 'favicon', 'system_currency', 'currency_position', 'currency_decimals']) => 'general',
        $errors->hasAny(['whatsapp_number', 'whatsapp_buy_now_message']) => 'whatsapp',
        $errors->hasAny(['recaptcha_site_key', 'recaptcha_secret_key']) => 'recaptcha',
        $errors->hasAny(['script_header', 'script_body']) => 'seo',
        default => 'general',
    };
    $recaptchaOn = old('_token') ? (bool) old('recaptcha_enabled') : ($settings['recaptcha_enabled'] ?? '0') === '1';
@endphp

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Settings</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'System Settings' }}</h4>
        </div>
    </div>

    <div class="ol-card p-4">
        <div class="ol-card-body">
            <form action="{{ route('admin.settings.system.update') }}" method="post" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="cms-tab-nav mb-4" id="settings-tab" role="tablist">
                    <button class="nav-link {{ $activeTab === 'general' ? 'active' : '' }}" id="settings-general-tab" data-bs-toggle="pill" data-bs-target="#settings-general" type="button" role="tab"
                        aria-controls="settings-general" aria-selected="{{ $activeTab === 'general' ? 'true' : 'false' }}">
                        <span class="tab-icon"><i class="bi bi-sliders"></i></span>
                        <span>{{ 'General' }}</span>
                    </button>
                    <button class="nav-link {{ $activeTab === 'whatsapp' ? 'active' : '' }}" id="settings-whatsapp-tab" data-bs-toggle="pill" data-bs-target="#settings-whatsapp" type="button" role="tab"
                        aria-controls="settings-whatsapp" aria-selected="{{ $activeTab === 'whatsapp' ? 'true' : 'false' }}">
                        <span class="tab-icon"><i class="bi bi-whatsapp"></i></span>
                        <span>{{ 'WhatsApp Buy Now' }}</span>
                    </button>
                    <button class="nav-link {{ $activeTab === 'recaptcha' ? 'active' : '' }}" id="settings-recaptcha-tab" data-bs-toggle="pill" data-bs-target="#settings-recaptcha" type="button" role="tab"
                        aria-controls="settings-recaptcha" aria-selected="{{ $activeTab === 'recaptcha' ? 'true' : 'false' }}">
                        <span class="tab-icon"><i class="bi bi-shield-check"></i></span>
                        <span>{{ 'reCAPTCHA' }}</span>
                    </button>
                    <button class="nav-link {{ $activeTab === 'seo' ? 'active' : '' }}" id="settings-seo-tab" data-bs-toggle="pill" data-bs-target="#settings-seo" type="button" role="tab"
                        aria-controls="settings-seo" aria-selected="{{ $activeTab === 'seo' ? 'true' : 'false' }}">
                        <span class="tab-icon"><i class="bi bi-code-slash"></i></span>
                        <span>{{ 'SEO & Scripts' }}</span>
                    </button>
                </div>

                <div class="tab-content w-100" id="settings-tabContent">
                    {{-- General: branding --}}
                    <div class="tab-pane fade {{ $activeTab === 'general' ? 'show active' : '' }}" id="settings-general" role="tabpanel" aria-labelledby="settings-general-tab" tabindex="0">
                        <div class="row">
                            @foreach ([
                                'admin_sidebar_logo' => ['label' => 'Admin Sidebar Logo', 'types' => 'jpg,jpeg,png,svg,webp', 'maxKb' => 2048,
                                    'hint' => 'Shown at the top of the admin sidebar. Recommended height: 48 px', 'default' => 'the watch icon and site name'],
                                'favicon' => ['label' => 'Favicon', 'types' => 'ico,png,svg,webp', 'maxKb' => 1024,
                                    'hint' => 'Browser tab icon for the website and admin. Recommended: 32 × 32 px', 'default' => 'the default favicon'],
                            ] as $field => $opt)
                                <div class="col-md-6 mb-3">
                                    <label class="form-label ol-form-label" for="{{ $field }}">{{ $opt['label'] }}</label>
                                    @include('backend::components.upload-field', ['upload' => [
                                        'name' => $field,
                                        'path' => $settings[$field] ?? null,
                                        'title' => $opt['label'],
                                        'types' => $opt['types'],
                                        'maxKb' => $opt['maxKb'],
                                        'hint' => $opt['hint'],
                                    ]])
                                    @error($field)
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                    @if (! empty($settings[$field]))
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" name="remove_{{ $field }}" value="1" id="remove_{{ $field }}">
                                            <label class="form-check-label small" for="remove_{{ $field }}">Remove and use {{ $opt['default'] }}</label>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @php
                            $currentCode = old('system_currency', $settings['system_currency'] ?? 'USD');
                            $currentPosition = old('currency_position', $settings['currency_position'] ?? '');
                            $currentDecimals = (string) old('currency_decimals', $settings['currency_decimals'] ?? '2');
                        @endphp
                        <h6 class="fw-bold mt-2 mb-3"><i class="bi bi-currency-exchange me-1 text-primary"></i> {{ 'Currency' }}</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label ol-form-label" for="system_currency">{{ 'System Currency' }} <span class="text-danger">*</span></label>
                                <select name="system_currency" id="system_currency" class="form-select ol-form-control @error('system_currency') is-invalid @enderror">
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->code }}" data-symbol="{{ $currency->symbol }}" data-position="{{ $currency->position }}"
                                            {{ $currentCode === $currency->code ? 'selected' : '' }}>
                                            {{ $currency->code }} ({{ $currency->symbol }}) - {{ $currency->currency_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('system_currency')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label ol-form-label" for="currency_position">{{ 'Symbol Position' }}</label>
                                <select name="currency_position" id="currency_position" class="form-select ol-form-control @error('currency_position') is-invalid @enderror">
                                    <option value="" {{ $currentPosition === '' ? 'selected' : '' }}>{{ "Currency's default" }}</option>
                                    <option value="left" {{ $currentPosition === 'left' ? 'selected' : '' }}>{{ 'Left (e.g. $100)' }}</option>
                                    <option value="right" {{ $currentPosition === 'right' ? 'selected' : '' }}>{{ 'Right (e.g. 100$)' }}</option>
                                </select>
                                @error('currency_position')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label ol-form-label" for="currency_decimals">{{ 'Decimal Places' }}</label>
                                <select name="currency_decimals" id="currency_decimals" class="form-select ol-form-control @error('currency_decimals') is-invalid @enderror">
                                    @foreach (['0' => '0 (1,250)', '2' => '2 (1,250.00)', '3' => '3 (1,250.000)'] as $value => $label)
                                        <option value="{{ $value }}" {{ $currentDecimals === (string) $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('currency_decimals')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <small class="text-muted">Preview: <strong id="currency_preview">{{ currency(1250) }}</strong></small>
                            </div>
                        </div>
                    </div>

                    {{-- WhatsApp "Buy Now" --}}
                    <div class="tab-pane fade {{ $activeTab === 'whatsapp' ? 'show active' : '' }}" id="settings-whatsapp" role="tabpanel" aria-labelledby="settings-whatsapp-tab" tabindex="0">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="whatsapp_number">{{ 'Buy Now WhatsApp Number' }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-whatsapp text-success"></i></span>
                                    <input type="text" name="whatsapp_number" id="whatsapp_number"
                                        class="form-control ol-form-control @error('whatsapp_number') is-invalid @enderror"
                                        value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}"
                                        placeholder="{{ 'e.g. +971501234567' }}"
                                        oninput="this.value = this.value.replace(/[^0-9+ -]/g, '')">
                                </div>
                                @error('whatsapp_number')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">With country code. The "Buy Now" button opens a WhatsApp chat with this number. Leave empty to hide it.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="whatsapp_buy_now_message">{{ 'Pre-filled Message' }}</label>
                                <textarea rows="3" name="whatsapp_buy_now_message" id="whatsapp_buy_now_message"
                                    class="form-control ol-form-control @error('whatsapp_buy_now_message') is-invalid @enderror"
                                    placeholder="{{ 'e.g. Hi, I would like to buy {product}. {url}' }}">{{ old('whatsapp_buy_now_message', $settings['whatsapp_buy_now_message'] ?? '') }}</textarea>
                                @error('whatsapp_buy_now_message')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    Optional. <code>{product}</code> is replaced with the product name and <code>{url}</code> with the product link.
                                </small>
                            </div>
                        </div>
                    </div>

                    {{-- reCAPTCHA --}}
                    <div class="tab-pane fade {{ $activeTab === 'recaptcha' ? 'show active' : '' }}" id="settings-recaptcha" role="tabpanel" aria-labelledby="settings-recaptcha-tab" tabindex="0">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label ol-form-label">{{ 'Google reCAPTCHA (v2 checkbox)' }}</label>
                                <div class="d-flex align-items-center mt-2">
                                    <label class="status-pill-toggle">
                                        <input type="checkbox" name="recaptcha_enabled" value="1" id="recaptcha_enabled" {{ $recaptchaOn ? 'checked' : '' }}>
                                        <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Enabled</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Disabled</span><span class="status-pill-toggle__knob"></span></span>
                                    </label>
                                </div>
                                <small class="text-muted">Protects public forms (e.g. contact form) from spam. Get keys at
                                    <a href="https://www.google.com/recaptcha/admin" target="_blank" rel="noopener">google.com/recaptcha/admin</a>.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="recaptcha_site_key">{{ 'Site Key' }}</label>
                                <input type="text" name="recaptcha_site_key" id="recaptcha_site_key"
                                    class="form-control ol-form-control @error('recaptcha_site_key') is-invalid @enderror"
                                    value="{{ old('recaptcha_site_key', $settings['recaptcha_site_key'] ?? '') }}" placeholder="{{ 'Enter site key' }}">
                                @error('recaptcha_site_key')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="recaptcha_secret_key">{{ 'Secret Key' }}</label>
                                <div class="input-group">
                                    <input type="password" name="recaptcha_secret_key" id="recaptcha_secret_key"
                                        class="form-control ol-form-control @error('recaptcha_secret_key') is-invalid @enderror"
                                        value="{{ old('recaptcha_secret_key', $settings['recaptcha_secret_key'] ?? '') }}" placeholder="{{ 'Enter secret key' }}" autocomplete="off">
                                    <button class="btn btn-outline-secondary js-toggle-secret" type="button" data-target="#recaptcha_secret_key" aria-label="Show / hide">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('recaptcha_secret_key')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    {{-- SEO & Scripts --}}
                    <div class="tab-pane fade {{ $activeTab === 'seo' ? 'show active' : '' }}" id="settings-seo" role="tabpanel" aria-labelledby="settings-seo-tab" tabindex="0">
                        <div class="alert alert-warning small">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            These codes are added to every page of the website exactly as entered (e.g. Google Analytics, Tag Manager, Meta Pixel, site verification tags). Only paste code from trusted sources.
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="script_header">{{ 'Head Script' }}</label>
                                <textarea rows="10" name="script_header" id="script_header" spellcheck="false"
                                    class="form-control ol-form-control font-monospace fs-12px @error('script_header') is-invalid @enderror"
                                    placeholder="{{ '<!-- e.g. Google Analytics / Tag Manager <script> -->' }}">{{ old('script_header', $settings['script_header'] ?? '') }}</textarea>
                                @error('script_header')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Added just before <code>&lt;/head&gt;</code>.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="script_body">{{ 'Body Script' }}</label>
                                <textarea rows="10" name="script_body" id="script_body" spellcheck="false"
                                    class="form-control ol-form-control font-monospace fs-12px @error('script_body') is-invalid @enderror"
                                    placeholder="{{ '<!-- e.g. Google Tag Manager <noscript> -->' }}">{{ old('script_body', $settings['script_body'] ?? '') }}</textarea>
                                @error('script_body')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Added right after the opening <code>&lt;body&gt;</code> tag.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn ol-btn-primary">
                        <i class="bi bi-check2 me-1"></i> {{ 'Save Changes' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    @vite(['Modules/Backend/resources/assets/js/setting/index.js'])
@endpush
