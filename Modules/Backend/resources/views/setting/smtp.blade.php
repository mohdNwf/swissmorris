@extends('backend::layouts.admin')

@push('title', 'SMTP Settings')

@php
    $val = fn ($key, $default = '') => old($key, $smtp[$key] ?? $default);
@endphp

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Settings</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'SMTP Settings' }}</h4>
        </div>
    </div>

    <div class="ol-card p-4">
        <div class="ol-card-body">
            <form action="{{ route('admin.settings.smtp.update') }}" method="post" novalidate>
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label ol-form-label" for="protocol">{{ 'Mailer' }} <span class="text-danger">*</span></label>
                        <select name="protocol" id="protocol" class="form-select ol-form-control @error('protocol') is-invalid @enderror">
                            <option value="smtp" {{ $val('protocol', 'smtp') === 'smtp' ? 'selected' : '' }}>SMTP</option>
                            <option value="sendmail" {{ $val('protocol') === 'sendmail' ? 'selected' : '' }}>Sendmail (server mail)</option>
                        </select>
                        @error('protocol')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3 smtp-only">
                        <label class="form-label ol-form-label" for="crypto">{{ 'Encryption' }} <span class="text-danger">*</span></label>
                        <select name="crypto" id="crypto" class="form-select ol-form-control @error('crypto') is-invalid @enderror">
                            <option value="tls" {{ $val('crypto', 'tls') === 'tls' ? 'selected' : '' }}>TLS (port 587)</option>
                            <option value="ssl" {{ $val('crypto') === 'ssl' ? 'selected' : '' }}>SSL (port 465)</option>
                            <option value="none" {{ $val('crypto') === 'none' ? 'selected' : '' }}>None</option>
                        </select>
                        @error('crypto')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3 smtp-only">
                        <label class="form-label ol-form-label" for="host">{{ 'SMTP Host' }} <span class="text-danger">*</span></label>
                        <input type="text" name="host" id="host" class="form-control ol-form-control @error('host') is-invalid @enderror"
                            value="{{ $val('host') }}" placeholder="{{ 'e.g. smtp.gmail.com' }}">
                        @error('host')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3 smtp-only">
                        <label class="form-label ol-form-label" for="port">{{ 'SMTP Port' }} <span class="text-danger">*</span></label>
                        <input type="number" min="1" max="65535" name="port" id="port" class="form-control ol-form-control @error('port') is-invalid @enderror"
                            value="{{ $val('port', 587) }}" placeholder="{{ 'e.g. 587' }}">
                        @error('port')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3 smtp-only">
                        <label class="form-label ol-form-label" for="username">{{ 'SMTP Username' }}</label>
                        <input type="text" name="username" id="username" class="form-control ol-form-control @error('username') is-invalid @enderror"
                            value="{{ $val('username') }}" placeholder="{{ 'Enter SMTP username' }}" autocomplete="off">
                        @error('username')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3 smtp-only">
                        <label class="form-label ol-form-label" for="smtp_password">{{ 'SMTP Password' }}</label>
                        <div class="input-group">
                            <input type="password" name="password" id="smtp_password" class="form-control ol-form-control @error('password') is-invalid @enderror"
                                placeholder="{{ $hasPassword ? '•••••••• (saved, leave empty to keep)' : 'Enter SMTP password' }}" autocomplete="new-password">
                            <button class="btn btn-outline-secondary js-toggle-secret" type="button" data-target="#smtp_password" aria-label="Show / hide">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Stored encrypted.</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label ol-form-label" for="from_email">{{ 'From Email' }} <span class="text-danger">*</span></label>
                        <input type="email" name="from_email" id="from_email" class="form-control ol-form-control @error('from_email') is-invalid @enderror"
                            value="{{ $val('from_email') }}" placeholder="{{ 'e.g. no-reply@yourstore.com' }}">
                        @error('from_email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label ol-form-label" for="from_name">{{ 'From Name' }}</label>
                        <input type="text" name="from_name" id="from_name" class="form-control ol-form-control @error('from_name') is-invalid @enderror"
                            value="{{ $val('from_name') }}" placeholder="{{ config('app.name') }}">
                        @error('from_name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-2">
                    <button type="submit" class="btn ol-btn-primary">
                        <i class="bi bi-check2 me-1"></i> {{ 'Save Changes' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="ol-card p-4 mt-3">
        <div class="ol-card-body">
            <h5 class="title fs-16px mb-3"><i class="bi bi-send me-2 text-primary"></i>{{ 'Send Test Email' }}</h5>
            <form action="{{ route('admin.settings.smtp.test') }}" method="post" novalidate>
                @csrf
                <div class="row align-items-start">
                    <div class="col-md-8 mb-2">
                        <input type="email" name="test_email" class="form-control ol-form-control @error('test_email') is-invalid @enderror"
                            value="{{ old('test_email', auth()->user()->email) }}" placeholder="{{ 'Recipient email' }}">
                        @error('test_email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Uses the saved settings. Save any changes first.</small>
                    </div>
                    <div class="col-md-4 mb-2 text-md-end">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-send me-1"></i> {{ 'Send Test Email' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    @vite(['Modules/Backend/resources/assets/js/setting/index.js'])
@endpush
