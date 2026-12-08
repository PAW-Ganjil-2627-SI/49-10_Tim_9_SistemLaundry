@extends(auth()->check() ? 'layouts.app' : 'layouts.auth')

@section('title', 'Akses ditolak')
@section('section-label', 'Akses ditolak')

@section(auth()->check() ? 'content' : 'auth-content')
<div class="surface error-panel">
    <h1>Akses ditolak</h1>
    <p>Akun Anda tidak memiliki izin untuk membuka halaman ini.</p>
    <a href="{{ route(auth()->check() ? 'dashboard' : 'login') }}" class="button button-primary"><x-icon name="arrow-left" /> Kembali</a>
</div>
@endsection
