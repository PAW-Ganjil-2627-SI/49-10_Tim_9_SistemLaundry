@extends('layouts.base')

@section('body')
<main class="auth-shell">
    <div class="auth-photo">
        <x-brand />
    </div>
    <div class="auth-main">
        <div class="auth-card">
            @yield('auth-content')
        </div>
    </div>
</main>
@endsection
