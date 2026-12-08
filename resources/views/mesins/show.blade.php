@extends('layouts.app')

@section('title', 'Detail mesin')
@section('section-label', 'Mesin')

@section('content')
<x-record-detail :title="$mesin->kode_mesin" :back-url="route('mesin.index')"
    :fields="[
        'Jenis mesin' => $mesin->machineTypeLabel(),
        'Merek' => $mesin->merek,
        'Model' => $mesin->model,
        'Kapasitas' => $mesin->capacityLabel(),
        'Status operasional' => $mesin->operationalStatusLabel(),
    ]"
    :edit-url="auth()->user()->isAdmin() ? route('mesin.edit', $mesin) : null" />
@endsection
