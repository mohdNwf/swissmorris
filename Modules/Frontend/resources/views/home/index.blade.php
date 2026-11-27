@extends('frontend::layouts.master')

@section('meta_title', config('app.name'))

@section('content')
    <section class="home-hero">
        <div class="container">
            <h1 class="home-hero__title">{{ config('app.name') }}</h1>
            <p class="home-hero__text">Frontend module is ready. Build your pages under <code>Modules/Frontend</code>.</p>
        </div>
    </section>
@endsection
