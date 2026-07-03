@extends('adminlte::page')

@section('title', 'Edit Company')

@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>

        <i class="fas fa-edit"></i>

        Edit Company

    </h1>

    <a href="{{ route('companies.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Kembali

    </a>

</div>

@stop

@section('content')

<form action="{{ route('companies.update', $company) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <x-ui.card
        title="Edit Company"
        icon="fas fa-building">

        @include('companies._form')

        <hr>

        <div class="d-flex justify-content-end">

            <x-ui.button
                variant="secondary"
                type="button"
                onclick="window.location='{{ route('companies.index') }}'">

                Batal

            </x-ui.button>

            <x-ui.button
                class="ml-2"
                variant="warning"
                type="submit"
                icon="fas fa-save">

                Update Company

            </x-ui.button>

        </div>

    </x-ui.card>

</form>

@stop