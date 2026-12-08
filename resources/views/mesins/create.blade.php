@extends('layouts.app')

@section('title', 'Tambah mesin')
@section('section-label', 'Mesin')

@section('content')
<x-edit-record title="Tambah mesin" :back-url="route('mesin.index')" :action="route('mesin.store')">
    @include('mesins.fields')
</x-edit-record>
@endsection
