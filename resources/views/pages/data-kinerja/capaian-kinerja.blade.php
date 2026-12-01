@extends('layouts.app')

@section('title', 'Capaian Kinerja | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Data & Kinerja', 'href' => route('data-kinerja.index')],
        ['label' => 'Capaian Kinerja'],
    ]" />
    @include('sections.capaian-kinerja', ['lppd' => $lppd])
@endsection
