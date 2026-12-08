@props(['title', 'backUrl', 'fields', 'editUrl' => null])
<a class="back-link" href="{{ $backUrl }}"><x-icon name="arrow-left" /> Kembali ke daftar</a>
<div class="page-heading">
    <h1>{{ $title }}</h1>
    @if ($editUrl)
        <a href="{{ $editUrl }}" class="button button-primary"><x-icon name="pencil" /> Ubah data</a>
    @endif
</div>
<section class="surface record-detail">
    <dl class="data-fields">
        @foreach ($fields as $label => $value)
            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
        @endforeach
    </dl>
</section>
