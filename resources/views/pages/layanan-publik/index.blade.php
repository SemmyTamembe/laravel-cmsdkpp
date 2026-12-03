@extends('layouts.app')

@section('title', 'Layanan Publik | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[['label' => 'Layanan Publik']]" />
    @include('sections.standar-pelayanan')
    @include('sections.layanan-publik')
@endsection
