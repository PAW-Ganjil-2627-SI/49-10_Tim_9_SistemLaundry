@extends('layouts.app')

@section('title', 'Tambah layanan')
@section('section-label', 'Layanan')

@section('content')
<x-edit-record title="Tambah layanan" :back-url="route('service.index')" :action="route('service.store')">
    @include('service.fields')
</x-edit-record>
@endsection
