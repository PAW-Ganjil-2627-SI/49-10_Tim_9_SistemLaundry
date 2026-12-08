@extends('layouts.app')

@section('title', 'Layanan')
@section('section-label', 'Layanan')

@section('content')
<x-module-list
    title="Daftar layanan" description="Jenis paket, tarif, dan estimasi waktu pengerjaan laundry."
    :records="$services" :search="$search" route-prefix="service" search-label="Cari nama atau kode layanan"
    :create-label="auth()->user()->isAdmin() ? 'Tambah layanan' : null" :wide="true">
    <x-slot:headers>
        <tr>
            <th scope="col">Kode layanan</th>
            <th scope="col">Nama layanan</th>
            <th scope="col">Jenis paket</th>
            <th scope="col">Tarif</th>
            <th scope="col">Estimasi waktu</th>
            <th scope="col" class="actions-cell">Aksi</th>
        </tr>
    </x-slot:headers>
    @forelse ($services as $service)
        <tr>
            <td><span class="record-code">{{ $service->kode_servis }}</span></td>
            <td><a class="record-link" href="{{ route('service.show', $service) }}">{{ $service->nama_servis }}</a></td>
            <td>{{ $service->packageTypeLabel() }}</td>
            <td class="money">Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
            <td>{{ $service->estimatedTimeLabel() }}</td>
            <td class="actions-cell">
                <x-record-actions :show-url="route('service.show', $service)"
                    :edit-url="auth()->user()->isAdmin() ? route('service.edit', $service) : null"
                    :delete-url="auth()->user()->isAdmin() ? route('service.destroy', $service) : null"
                    :record-name="$service->nama_servis" />
            </td>
        </tr>
    @empty
        <tr><td class="table-empty" colspan="6">{{ $search === '' ? 'Belum ada layanan.' : 'Layanan tidak ditemukan.' }}</td></tr>
    @endforelse
</x-module-list>
@endsection
