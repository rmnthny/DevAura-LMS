@extends('layouts.public-site')

@push('public-page-styles')
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <style>
.public-login-stage.auth-body {
    box-sizing: border-box;
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    width: 100%;
    min-height: 65vh;
    padding: clamp(1.5rem, 5vw, 4rem) 1rem;
    align-items: center;
}

.public-login-stage .auth-unified-card {
    box-sizing: border-box;
    width: 100%;
    max-width: 68rem;
    min-width: 0;
    margin-inline: auto;
}
    </style>
@endpush

@section('content')
    <div class="public-login-stage auth-body">
        <div class="auth-unified-card">
            @yield('login-form')
        </div>
    </div>
@endsection