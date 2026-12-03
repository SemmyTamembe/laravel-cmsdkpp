@extends('layouts.app')

@section('title', 'Standar Pelayanan | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Layanan Publik', 'href' => route('layanan.index')],
        ['label' => 'Standar Pelayanan'],
    ]" />
    @include('sections.standar-pelayanan')
@endsection
