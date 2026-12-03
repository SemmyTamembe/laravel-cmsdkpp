@extends('layouts.app')

@section('title', 'Struktur Organisasi | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Profil Dinas', 'href' => route('profil.sejarah')],
        ['label' => 'Struktur Organisasi'],
    ]" />
    @include('sections.struktur-organisasi')
@endsection
