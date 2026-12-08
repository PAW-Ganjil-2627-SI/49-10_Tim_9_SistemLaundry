@extends('layouts.auth')

@section('title', 'Masuk')

@section('auth-content')
<h1>Masuk</h1>
<p class="auth-intro">Masuk ke akun Sistem Laundry Anda.</p>

<form method="POST" action="{{ route('login.process') }}" class="form-stack">
    @csrf
    <x-field name="email" label="Email" type="email" autocomplete="username" maxlength="255" autofocus />
    <x-field name="password" label="Kata sandi" type="password" autocomplete="current-password" />
    <button class="button button-primary auth-submit" type="submit">Masuk <x-icon name="arrow-right" /></button>
</form>

<p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pelanggan</a></p>
@endsection
