@extends('adminlte::page')

@section('title', 'Master Position')

@section('content_header')
    <h1>Master Position</h1>
@stop

@section('content')

<div class="card shadow">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h3 class="card-title">
            Data Position
        </h3>

        <a href="{{ route('positions.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>
            Tambah Position

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped datatable">

            <thead class="table-dark">

                <tr>
                    <th width="60">No</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Deskripsi</th>
                    <th width="170" class="text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

            @forelse($positions as $position)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $position->department->name }}</td>

                    <td>{{ $position->name }}</td>

                    <td>{{ $position->description }}</td>

                    <td class="text-center">

                        <a href="{{ route('positions.edit', $position->id) }}"
                           class="btn btn-warning btn-sm"
                           title="Edit">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form action="{{ route('positions.destroy', $position->id) }}"
                              method="POST"
                              class="d-inline delete-form">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    title="Hapus">

                                <i class="fas fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5" class="text-center text-muted">

                        <i class="fas fa-folder-open"></i>
                        Belum ada data Position.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop