@extends('layouts.app')

@section('title', 'Visi, Misi, dan Tujuan | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Profil Dinas', 'href' => route('profil.sejarah')],
        ['label' => 'Visi, Misi & Tujuan'],
    ]" />
    @include('sections.visi-misi')
@endsection
