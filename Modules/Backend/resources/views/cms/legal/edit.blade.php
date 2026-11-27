@extends('backend::layouts.admin')

@push('title', 'Legal Documents CMS')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">CMS Pages</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'Legal Documents CMS' }}</h4>
        </div>
    </div>

    <!-- Stepper Navigation -->
    <div class="ol-card p-4 mb-4">
        <div class="ol-card-body">
            <h5 class="fw-bold mb-3" style="color: var(--admin-text);">Legal Document Steps</h5>

            <div class="stepper-container d-flex align-items-center flex-wrap gap-2">
                @php
                    $isNewSelected = request()->query('id') === 'new' || $documents->isEmpty();
                @endphp

                @foreach ($documents as $index => $doc)
                    <a href="{{ route('admin.legal_cms', ['id' => $doc->id]) }}"
                       class="step-item d-flex align-items-center text-decoration-none {{ !$isNewSelected && $activeDoc && $activeDoc->id === $doc->id ? 'active' : '' }}">
                        <div class="step-icon d-flex align-items-center justify-content-center me-3">
                            {{ $index + 1 }}
                        </div>
                        <div class="step-label">
                            <div class="step-title">{{ $doc->title }}</div>
                            <div class="step-subtitle">Step {{ $index + 1 }} · {{ $doc->status ? 'Active' : 'Inactive' }}</div>
                        </div>
                    </a>
                    @if (!$loop->last)
                        <div class="step-line flex-grow-1 d-none d-xl-block"></div>
                    @endif
                @endforeach

                @if ($documents->isNotEmpty())
                    <div class="step-line flex-grow-1 d-none d-xl-block"></div>
                @endif

                <a href="{{ route('admin.legal_cms', ['id' => 'new']) }}"
                   class="step-item d-flex align-items-center text-decoration-none {{ $isNewSelected ? 'active' : '' }}">
                    <div class="step-icon d-flex align-items-center justify-content-center me-3 bg-success text-white">
                        <i class="bi bi-plus-lg"></i>
                    </div>
                    <div class="step-label">
                        <div class="step-title">Add Document</div>
                        <div class="step-subtitle">Create new step</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="ol-card p-4">
        <div class="ol-card-body">
            @if ($isNewSelected)
                <!-- Create Document Form -->
                <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                    <h5 class="fw-bold mb-0 text-success"><i class="bi bi-plus-circle-fill me-2"></i>Create New Legal Document</h5>
                </div>

                <form action="{{ route('admin.legal_cms_store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="bi bi-file-earmark-text me-2"></i>Document Details</h6>

                        <!-- Title -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Document Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control ol-form-control" value="{{ old('title') }}" placeholder="e.g. Terms of Service" required>
                            @error('title')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Slug (URL Name)</label>
                            <input type="text" name="slug" class="form-control ol-form-control" value="{{ old('slug') }}" placeholder="e.g. terms-of-service (leave empty to auto-generate)">
                            @error('slug')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sort Order -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Sort Order</label>
                            <input type="number" min="0" step="1" name="sort_order" class="form-control ol-form-control" value="{{ old('sort_order') }}" placeholder="Leave empty to add at the end">
                            @error('sort_order')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="d-flex align-items-center mb-2">
                                <label class="status-pill-toggle">
                                    <input type="checkbox" role="switch" id="statusSwitch" name="status" value="1" {{ old('_token') && ! old('status') ? '' : 'checked' }}>
                                    <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span>
                                </label>
                                <span class="ms-2 fw-semibold">Document Status</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label class="form-label ol-form-label">Document Content</label>
                            <textarea rows="10" name="description" class="form-control ol-form-control text_editor" placeholder="Enter document body content">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-search me-2"></i>SEO Metadata</h6>

                        <!-- Meta Title -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control ol-form-control" value="{{ old('meta_title') }}" placeholder="Enter meta title">
                            @error('meta_title')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Meta Keywords -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control ol-form-control" value="{{ old('meta_keywords') }}" placeholder="Enter meta keywords">
                            @error('meta_keywords')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Meta Description -->
                        <div class="col-12 mb-3">
                            <label class="form-label ol-form-label">Meta Description</label>
                            <textarea name="meta_description" rows="3" class="form-control ol-form-control" placeholder="Enter meta description">{{ old('meta_description') }}</textarea>
                            @error('meta_description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn ol-btn-primary mt-3">
                        <span>Create Document</span>
                    </button>
                </form>
            @else
                <!-- Edit Document Form -->
                <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                    <h5 class="fw-bold mb-0" style="color: var(--admin-text);"><i class="bi bi-pencil-square me-2"></i>Edit: {{ $activeDoc->title }}</h5>

                    <form action="{{ route('admin.legal_cms_delete', ['id' => encrypt($activeDoc->id)]) }}" method="post" onsubmit="return confirm('Are you sure you want to delete this legal document? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                            <i class="bi bi-trash-fill me-1"></i> Delete Document
                        </button>
                    </form>
                </div>

                <form action="{{ route('admin.legal_cms_update', ['id' => encrypt($activeDoc->id)]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="bi bi-file-earmark-text me-2"></i>Document Details</h6>

                        <!-- Title -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Document Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control ol-form-control" value="{{ old('title', $activeDoc->title) }}" placeholder="e.g. Terms of Service" required>
                            @error('title')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Slug (URL Name)</label>
                            <input type="text" name="slug" class="form-control ol-form-control" value="{{ old('slug', $activeDoc->slug) }}" placeholder="e.g. terms-of-service">
                            @error('slug')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sort Order -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Sort Order</label>
                            <input type="number" min="0" step="1" name="sort_order" class="form-control ol-form-control" value="{{ old('sort_order', $activeDoc->sort_order) }}" placeholder="e.g. 1">
                            @error('sort_order')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="d-flex align-items-center mb-2">
                                <label class="status-pill-toggle">
                                    <input type="checkbox" role="switch" id="statusSwitchEdit" name="status" value="1" {{ (old('_token') ? old('status') : $activeDoc->status) ? 'checked' : '' }}>
                                    <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span>
                                </label>
                                <span class="ms-2 fw-semibold">Document Status</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label class="form-label ol-form-label">Document Content</label>
                            <textarea rows="10" name="description" class="form-control ol-form-control text_editor" placeholder="Enter document body content">{{ old('description', $activeDoc->description) }}</textarea>
                            @error('description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-search me-2"></i>SEO Metadata</h6>

                        <!-- Meta Title -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control ol-form-control" value="{{ old('meta_title', $activeDoc->meta_title) }}" placeholder="Enter meta title">
                            @error('meta_title')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Meta Keywords -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label ol-form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control ol-form-control" value="{{ old('meta_keywords', $activeDoc->meta_keywords) }}" placeholder="Enter meta keywords">
                            @error('meta_keywords')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Meta Description -->
                        <div class="col-12 mb-3">
                            <label class="form-label ol-form-label">Meta Description</label>
                            <textarea name="meta_description" rows="3" class="form-control ol-form-control" placeholder="Enter meta description">{{ old('meta_description', $activeDoc->meta_description) }}</textarea>
                            @error('meta_description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn ol-btn-primary mt-3">
                            <span>Save Changes</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
