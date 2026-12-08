@extends('layouts.app')

@section('title', 'Detail pelanggan')
@section('section-label', 'Pelanggan')

@section('content')
<x-record-detail :title="$customer->nama_customer" :back-url="route('customer.index')"
    :fields="[
        'Nomor HP' => $customer->no_hp,
        'Alamat' => $customer->alamat,
        'Catatan penanganan khusus' => $customer->catatan_penanganan ?? 'Belum ada catatan.',
    ]"
    :edit-url="route('customer.edit', $customer)" />
@endsection
