@extends('layouts.app')

@section('title', 'Ubah pelanggan')
@section('section-label', 'Pelanggan')

@section('content')
<x-edit-record title="Ubah pelanggan" :back-url="route('customer.index')" :action="route('customer.update', $customer)" :editing="true">
    @include('customer.fields')
</x-edit-record>
@endsection
