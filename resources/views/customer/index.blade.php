@extends('layouts.app')

@section('title', 'Pelanggan')
@section('section-label', 'Pelanggan')

@section('content')
<x-module-list
    title="Daftar pelanggan" description="Data kontak pelanggan laundry."
    :records="$customers" :search="$search" route-prefix="customer" search-label="Cari nama atau nomor HP"
    create-label="Tambah pelanggan">
    <x-slot:headers>
        <tr><th scope="col">Nama pelanggan</th><th scope="col">Nomor HP</th><th scope="col">Alamat</th><th scope="col" class="actions-cell">Aksi</th></tr>
    </x-slot:headers>
    @forelse ($customers as $customer)
        <tr>
            <td><a class="record-link" href="{{ route('customer.show', $customer) }}">{{ $customer->nama_customer }}</a></td>
            <td>{{ $customer->no_hp }}</td>
            <td class="address-cell">{{ $customer->alamat }}</td>
            <td class="actions-cell">
                <x-record-actions :show-url="route('customer.show', $customer)" :edit-url="route('customer.edit', $customer)"
                    :delete-url="auth()->user()->isAdmin() ? route('customer.destroy', $customer) : null"
                    :record-name="$customer->nama_customer" />
            </td>
        </tr>
    @empty
        <tr><td class="table-empty" colspan="4">{{ $search === '' ? 'Belum ada pelanggan.' : 'Pelanggan tidak ditemukan.' }}</td></tr>
    @endforelse
</x-module-list>
@endsection
