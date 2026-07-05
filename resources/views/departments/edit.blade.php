@extends('adminlte::page')

@section('title', 'Edit Department')

@section('content_header')
    <h1>Edit Department</h1>
@stop

@section('content')

<div class="card shadow">

    <div class="card-header">

        <h3 class="card-title">
            Form Edit Department
        </h3>

    </div>

    <form action="{{ route('departments.update', $department->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group">

                <label>Nama Department <span class="text-danger">*</span></label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $department->name) }}"
                    placeholder="Masukkan nama department"
                    required>

                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="4"
                    placeholder="Masukkan deskripsi department">{{ old('description', $department->description) }}</textarea>

                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

        </div>

        <div class="card-footer">

            <button type="submit" class="btn btn-success">

                <i class="fas fa-save"></i>
                Update

            </button>

            <a href="{{ route('departments.index') }}"
               class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>
                Kembali

            </a>

        </div>

    </form>

</div>

@stop