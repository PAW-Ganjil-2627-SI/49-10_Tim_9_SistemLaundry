@extends('layouts.app')

@section('title', 'Mesin')
@section('section-label', 'Mesin')

@section('content')
<x-module-list
    title="Daftar mesin" description="Inventaris mesin cuci dan pengering beserta kapasitas dan statusnya."
    :records="$mesins" :search="$search" route-prefix="mesin" search-label="Cari kode, merek, atau model"
    :create-label="auth()->user()->isAdmin() ? 'Tambah mesin' : null" :wide="true">
    <x-slot:headers>
        <tr>
            <th scope="col">Kode mesin</th>
            <th scope="col">Merek</th>
            <th scope="col">Model</th>
            <th scope="col">Jenis</th>
            <th scope="col">Kapasitas</th>
            <th scope="col">Status</th>
            <th scope="col" class="actions-cell">Aksi</th>
        </tr>
    </x-slot:headers>
    @forelse ($mesins as $mesin)
        <tr>
            <td><span class="record-code">{{ $mesin->kode_mesin }}</span></td>
            <td><a class="record-link" href="{{ route('mesin.show', $mesin) }}">{{ $mesin->merek }}</a></td>
            <td>{{ $mesin->model }}</td>
            <td>{{ $mesin->machineTypeLabel() }}</td>
            <td>{{ $mesin->capacityLabel() }}</td>
            <td>
                <span @class([
                    'machine-status',
                    'machine-status-operational' => $mesin->status_operasional === 'operasional',
                    'machine-status-maintenance' => $mesin->status_operasional === 'perawatan',
                    'machine-status-inactive' => $mesin->status_operasional === 'tidak_operasional',
                ])>{{ $mesin->operationalStatusLabel() }}</span>
            </td>
            <td class="actions-cell">
                <x-record-actions :show-url="route('mesin.show', $mesin)"
                    :edit-url="auth()->user()->isAdmin() ? route('mesin.edit', $mesin) : null"
                    :delete-url="auth()->user()->isAdmin() ? route('mesin.destroy', $mesin) : null"
                    :record-name="$mesin->kode_mesin" />
            </td>
        </tr>
    @empty
        <tr><td class="table-empty" colspan="7">{{ $search === '' ? 'Belum ada mesin.' : 'Mesin tidak ditemukan.' }}</td></tr>
    @endforelse
</x-module-list>
@endsection
