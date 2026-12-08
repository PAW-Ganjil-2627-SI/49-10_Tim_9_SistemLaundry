@extends('layouts.app')

@section('title', 'Ubah mesin')
@section('section-label', 'Mesin')

@section('content')
<x-edit-record title="Ubah mesin" :back-url="route('mesin.index')" :action="route('mesin.update', $mesin)" :editing="true">
    @include('mesins.fields')
</x-edit-record>
@endsection
