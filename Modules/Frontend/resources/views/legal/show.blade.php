@extends('frontend::layouts.master')

@section('meta_title', $document->meta_title ?: $document->title)
@section('meta_description', $document->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags($document->description)), 160))
@section('meta_keywords', $document->meta_keywords ?? '')

@section('content')
    <section class="legal-hero">
        <div class="container">
            <nav class="legal-breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('frontend.home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <span>{{ $document->title }}</span>
            </nav>
            <h1 class="legal-title">{{ $document->title }}</h1>
            <p class="legal-updated">Last updated {{ $document->updated_at->format('F d, Y') }}</p>
        </div>
    </section>

    <section class="legal-body">
        <div class="container">
            <div class="row g-4 g-lg-5">
                @if ($documents->count() > 1)
                    <aside class="col-lg-3">
                        <nav class="legal-nav" aria-label="Legal documents">
                            @foreach ($documents as $item)
                                <a href="{{ route('frontend.legal.details', $item->slug) }}"
                                    class="legal-nav__link {{ $item->id === $document->id ? 'active' : '' }}"
                                    @if ($item->id === $document->id) aria-current="page" @endif>
                                    {{ $item->title }}
                                </a>
                            @endforeach
                        </nav>
                    </aside>
                @endif

                <div class="{{ $documents->count() > 1 ? 'col-lg-9' : 'col-lg-10 mx-auto' }}">
                    <article class="legal-content">
                        {!! $document->description !!}
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
