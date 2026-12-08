@props(['title', 'description', 'records', 'search', 'routePrefix', 'searchLabel', 'createLabel' => null, 'wide' => false])
<div class="page-heading">
    <div>
        <h1>{{ $title }}</h1>
        <p>{{ $description }}</p>
    </div>
    @if ($createLabel)
        <a class="button button-primary" href="{{ route($routePrefix.'.create') }}"><x-icon name="plus" /> {{ $createLabel }}</a>
    @endif
</div>

<section class="surface">
    <div class="list-toolbar">
        <span class="list-count">{{ number_format($records->total(), 0, ',', '.') }} data</span>
        <form class="search-form" method="GET" action="{{ route($routePrefix.'.index') }}" role="search">
            <label for="q" class="sr-only">{{ $searchLabel }}</label>
            <input id="q" type="search" name="q" value="{{ $search }}" placeholder="{{ $searchLabel }}" maxlength="100">
            <button type="submit" aria-label="Cari"><x-icon name="search" /></button>
        </form>
        @if ($search !== '')
            <a class="text-link" href="{{ route($routePrefix.'.index') }}">Hapus pencarian</a>
        @endif
    </div>
    <div class="table-scroll">
        <table @class(['module-table', 'module-table-wide' => $wide])>
            <thead>{{ $headers }}</thead>
            <tbody>{{ $slot }}</tbody>
        </table>
    </div>
    @if ($records->hasPages())
        <nav class="pager" aria-label="Halaman daftar">
            <span>Halaman {{ $records->currentPage() }} dari {{ $records->lastPage() }}</span>
            <div>
                @if ($records->previousPageUrl())
                    <a class="icon-button" href="{{ $records->previousPageUrl() }}" aria-label="Halaman sebelumnya"><x-icon name="arrow-left" /></a>
                @endif
                @if ($records->nextPageUrl())
                    <a class="icon-button" href="{{ $records->nextPageUrl() }}" aria-label="Halaman berikutnya"><x-icon name="arrow-right" /></a>
                @endif
            </div>
        </nav>
    @endif
</section>
