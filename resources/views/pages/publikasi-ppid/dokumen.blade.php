@extends('layouts.app')

@section('title', 'Dokumen PPID | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Publikasi & PPID', 'href' => route('publikasi.index')],
        ['label' => 'Dokumen E-PPID'],
    ]" />
    @include('sections.publikasi-ppid', ['documents' => $documents, 'budget' => $budget])
@endsection
