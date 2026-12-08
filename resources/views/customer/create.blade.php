@extends('layouts.app')

@section('title', 'Tambah pelanggan')
@section('section-label', 'Pelanggan')

@section('content')
<x-edit-record title="Tambah pelanggan" :back-url="route('customer.index')" :action="route('customer.store')">
    @include('customer.fields')
</x-edit-record>
@endsection
