@props(['showUrl' => null, 'editUrl' => null, 'deleteUrl' => null, 'recordName' => null])
<div class="record-actions">
    @if ($showUrl)
        <a class="icon-button" href="{{ $showUrl }}" aria-label="Lihat detail" title="Lihat detail"><x-icon name="eye" /></a>
    @endif
    @if ($editUrl)
        <a class="icon-button" href="{{ $editUrl }}" aria-label="Ubah data" title="Ubah data"><x-icon name="pencil" /></a>
    @endif
    @if ($deleteUrl)
        <form method="POST" action="{{ $deleteUrl }}" data-confirm="Hapus {{ $recordName }}?">
            @csrf
            @method('DELETE')
            <button class="icon-button icon-danger" type="submit" aria-label="Hapus data" title="Hapus data"><x-icon name="trash" /></button>
        </form>
    @endif
</div>
