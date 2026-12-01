@extends('layouts.app')

@section('title', 'Pengajuan Layanan Daring | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Layanan Publik', 'href' => route('layanan.index')],
        ['label' => 'Pengajuan Daring'],
    ]" />
    @include('sections.layanan-publik')
@endsection
