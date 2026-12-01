@extends('layouts.app')

@section('title', 'Statistik Komoditas | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Data & Kinerja', 'href' => route('data-kinerja.index')],
        ['label' => 'Statistik Komoditas'],
    ]" />
    @include('sections.statistik', [
        'dataProduksiTerverifikasi' => $dataProduksiTerverifikasi ?? [],
        'lppd' => $lppd,
    ])
@endsection
