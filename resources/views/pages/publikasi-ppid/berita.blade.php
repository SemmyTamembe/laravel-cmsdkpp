@extends('layouts.app')

@section('title', 'Warta Kegiatan | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Publikasi & PPID', 'href' => route('publikasi.index')],
        ['label' => 'Warta Kegiatan'],
    ]" />
    @include('sections.berita', ['programs' => $programs])
@endsection
