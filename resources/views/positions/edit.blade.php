@extends('adminlte::page')

@section('title', 'Tambah Position')

@section('content_header')
    <h1>Tambah Position</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('positions.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Department</label>

                <select name="department_id" class="form-control" required>
                    <option value="">-- Pilih Department --</option>

                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">
                            {{ $department->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>Nama Position</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="4"></textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('positions.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@stop