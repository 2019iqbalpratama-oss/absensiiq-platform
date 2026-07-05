@extends('adminlte::page')

@section('title', 'Edit Branch')

@section('content')

<x-layout.page-header
    title="Edit Branch"
    subtitle="Perbarui data cabang"
    icon="fas fa-code-branch">

    <a href="{{ route('branches.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Kembali

    </a>

</x-layout.page-header>

<form
    action="{{ route('branches.update', $branch) }}"
    method="POST">

    @csrf
    @method('PUT')

    @include('branches._form')

</form>

@endsection