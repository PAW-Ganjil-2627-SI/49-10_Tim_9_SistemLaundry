@extends('layouts.app')

@section('title', 'Ubah layanan')
@section('section-label', 'Layanan')

@section('content')
<x-edit-record title="Ubah layanan" :back-url="route('service.index')" :action="route('service.update', $service)" :editing="true">
    @include('service.fields')
</x-edit-record>
@endsection
