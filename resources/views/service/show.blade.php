@extends('layouts.app')

@section('title', 'Detail layanan')
@section('section-label', 'Layanan')

@section('content')
<x-record-detail :title="$service->nama_servis" :back-url="route('service.index')"
    :fields="[
        'Kode layanan' => $service->kode_servis,
        'Jenis paket' => $service->packageTypeLabel(),
        'Tarif' => 'Rp '.number_format($service->harga, 0, ',', '.'),
        'Estimasi waktu' => $service->estimatedTimeLabel(),
    ]"
    :edit-url="auth()->user()->isAdmin() ? route('service.edit', $service) : null" />
@endsection
