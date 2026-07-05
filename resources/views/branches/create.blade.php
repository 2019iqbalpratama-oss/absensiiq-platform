@extends('adminlte::page')

@section('title', 'Tambah Branch')

@section('content')

<x-layout.page-header
    title="Tambah Branch"
    subtitle="Tambahkan data cabang perusahaan"
    icon="fas fa-code-branch">

    <a href="{{ route('branches.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Kembali

    </a>

</x-layout.page-header>

<form
    action="{{ route('branches.store') }}"
    method="POST">

    @csrf

    @include('branches._form')

</form>

@endsection