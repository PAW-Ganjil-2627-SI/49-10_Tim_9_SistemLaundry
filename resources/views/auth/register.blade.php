@extends('layouts.auth')

@section('title', 'Daftar')

@section('auth-content')
<h1>Daftar akun</h1>
<p class="auth-intro">Buat akun pelanggan untuk melihat layanan dan data kontak Anda.</p>

<form method="POST" action="{{ route('register.process') }}" class="form-stack">
    @csrf
    <x-field name="name" label="Nama lengkap" autocomplete="name" maxlength="100" autofocus />
    <div class="field-grid">
        <x-field name="email" label="Email" type="email" autocomplete="email" maxlength="255" />
        <x-field name="no_hp" label="Nomor HP" type="tel" autocomplete="tel" maxlength="20" />
    </div>
    <x-field name="alamat" label="Alamat" type="textarea" autocomplete="street-address" maxlength="1000" />
    <div class="field-grid">
        <x-field name="password" label="Kata sandi" type="password" autocomplete="new-password" minlength="8" maxlength="72" help="Minimal 8 karakter." />
        <x-field name="password_confirmation" label="Konfirmasi kata sandi" type="password" autocomplete="new-password" minlength="8" maxlength="72" />
    </div>
    <button class="button button-primary auth-submit" type="submit">Daftar <x-icon name="arrow-right" /></button>
</form>

<p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
