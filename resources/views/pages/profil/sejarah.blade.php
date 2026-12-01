@extends('layouts.app')

@section('title', 'Profil dan Kelembagaan | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Profil Dinas', 'href' => route('profil.sejarah')],
        ['label' => 'Profil & Kelembagaan'],
    ]" />
    @include('sections.profil-sejarah')
@endsection
