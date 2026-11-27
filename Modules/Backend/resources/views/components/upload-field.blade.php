{{--
    Drag & drop image upload field.

    @include('backend::components.upload-field', ['upload' => [
        'name'   => 'thumbnail',               // required: input name (also the id unless 'id' is given)
        'id'     => 'thumbnail',               // optional
        'path'   => $course->thumbnail,        // optional stored path: shows its file name + View button
        'src'    => asset($logo),              // optional preview URL (default: getImage($path))
        'title'  => 'Course Thumbnail',        // optional preview-modal title
        'types'  => 'jpg,jpeg,png,webp',       // allowed extensions — copy the server 'mimes' rule
        'maxKb'  => 2048,                      // max size in KB — copy the server 'max' rule
        'hint'   => 'Recommended: 266 × 150 px', // optional extra note after the types / size
        'accept' => 'image/*',                 // optional picker filter (default: built from 'types'); null = none
        'class'  => 'image-upload',            // optional extra input classes
        'attrs'  => 'required',                // optional raw extra input attributes
        'viewId' => 'preview-image-btn',       // optional id for the View button
    ]])

    Options come in one $upload array so variables of the parent view can't leak in.
    'types' and 'maxKb' drive the hint text, the picker filter and the browser check in app.js;
    keep them equal to the field's server validation rule.
    Keeps .input-group + .btn-view-image so image-preview.js and the form error helpers
    keep working. Behaviour (drop, file name, trash) lives in app.js.
--}}
@php
    $uf = $upload + [
        'id' => $upload['name'],
        'path' => null,
        'src' => null,
        'title' => 'Image Preview',
        'types' => null,   // allowed extensions, same as the server 'mimes' rule, e.g. 'jpg,jpeg,png,webp'
        'maxKb' => 2048,   // same as the server 'max' rule
        'hint' => '',      // extra note shown after the types / size
        'class' => '',
        'attrs' => '',
        'viewId' => null,
    ];
    $ufTypes = $uf['types'] ? array_map('trim', explode(',', $uf['types'])) : [];
    $ufMaxMb = rtrim(rtrim(number_format($uf['maxKb'] / 1024, 1), '0'), '.');
    // The picker's filter follows the allowed types unless an explicit 'accept' is given
    $ufAccept = array_key_exists('accept', $upload)
        ? $upload['accept']
        : ($ufTypes ? implode(',', array_map(fn ($t) => '.'.$t, $ufTypes)) : 'image/*');
    $ufHint = implode('. ', array_filter([
        $ufTypes ? strtoupper(implode(', ', $ufTypes)).'. Max size: '.$ufMaxMb.'MB' : '',
        $uf['hint'],
    ]));
    $ufCurrent = $uf['path'] ? basename($uf['path']) : '';
    $ufSrc = $ufCurrent ? ($uf['src'] ?? getImage($uf['path'])) : '';
@endphp
<div class="input-group upload-field {{ $ufCurrent ? 'has-file' : '' }}">
    <label for="{{ $uf['id'] }}" class="upload-field__drop">
        <i class="bi bi-cloud-arrow-up-fill upload-field__icon"></i>
        <span class="upload-field__title">{{ 'Browse files to upload' }}</span>
        <span class="upload-field__hint">{{ 'or drag and drop' }}@if ($ufHint) · {{ $ufHint }}@endif</span>
    </label>

    <div class="upload-field__bar">
        <i class="bi bi-file-earmark-image-fill upload-field__bar-icon"></i>
        <span class="upload-field__name" data-empty="{{ 'No file selected' }}" data-current="{{ $ufCurrent }}">{{ $ufCurrent ?: 'No file selected' }}</span>
        <button type="button" class="btn-view-image upload-field__view {{ $ufCurrent ? '' : 'd-none' }}"
            @if ($uf['viewId']) id="{{ $uf['viewId'] }}" @endif
            data-src="{{ $ufSrc }}" data-original="{{ $ufSrc }}"
            data-title="{{ $uf['title'] }}">
            <i class="bi bi-eye"></i> {{ 'View' }}
        </button>
        <button type="button" class="upload-field__remove d-none" title="{{ 'Remove' }}" aria-label="{{ 'Remove selected file' }}">
            <i class="bi bi-trash3-fill"></i>
        </button>
    </div>

    <input type="file" name="{{ $uf['name'] }}" id="{{ $uf['id'] }}"
        class="upload-field__input {{ $uf['class'] }} @error($uf['name']) is-invalid @enderror"
        @if ($ufAccept) accept="{{ $ufAccept }}" @endif
        @if ($ufTypes) data-allowed="{{ implode(',', $ufTypes) }}" data-max-kb="{{ $uf['maxKb'] }}" @endif
        {!! $uf['attrs'] !!}>
</div>
