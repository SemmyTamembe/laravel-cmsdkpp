@extends('layouts.app')

@section('title', $unit->name . ' | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Bidang & UPTD', 'href' => route('bidang.index')],
        ['label' => $unit->name],
    ]" />
    @include('sections.bidang-uptd')
@endsection
