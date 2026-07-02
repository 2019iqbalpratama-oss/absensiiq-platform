@extends('adminlte::page')

@section('title', 'Tambah Position')

@section('content_header')
    <h1>Tambah Position</h1>
@stop

@section('content')

<div class="card shadow">

    <div class="card-header">

        <h3 class="card-title">
            Form Tambah Position
        </h3>

    </div>

    <form action="{{ route('positions.store') }}" method="POST">

        @csrf

        <div class="card-body">

            <div class="form-group">

                <label>Department <span class="text-danger">*</span></label>

                <select name="department_id"
                        class="form-control"
                        required>

                    <option value="">-- Pilih Department --</option>

                    @foreach($departments as $department)

                        <option value="{{ $department->id }}"
                            {{ old('department_id') == $department->id ? 'selected' : '' }}>

                            {{ $department->name }}

                        </option>

                    @endforeach

                </select>

                @error('department_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-group">

                <label>Nama Position <span class="text-danger">*</span></label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama position"
                       required>

                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea name="description"
                          rows="4"
                          class="form-control"
                          placeholder="Masukkan deskripsi">{{ old('description') }}</textarea>

                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

        </div>

        <div class="card-footer">

            <button type="submit"
                    class="btn btn-success">

                <i class="fas fa-save"></i>

                Simpan

            </button>

            <a href="{{ route('positions.index') }}"
               class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>

                Kembali

            </a>

        </div>

    </form>

</div>

@stop