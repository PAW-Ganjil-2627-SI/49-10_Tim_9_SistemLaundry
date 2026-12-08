@props(['title', 'backUrl', 'action', 'editing' => false])
<a class="back-link" href="{{ $backUrl }}"><x-icon name="arrow-left" /> Kembali ke daftar</a>
<div class="page-heading">
    <h1>{{ $title }}</h1>
</div>
<form class="surface record-form form-stack" method="POST" action="{{ $action }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif
    {{ $slot }}
    <div class="form-actions">
        <a href="{{ $backUrl }}" class="button button-secondary">Batal</a>
        <button class="button button-primary" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan' }}</button>
    </div>
</form>
