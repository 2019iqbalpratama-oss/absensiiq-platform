@extends('adminlte::page')

@section('title', 'Master Department')

@section('content_header')
    <h1>Master Department</h1>
@stop

@section('content')

<div class="card shadow">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h3 class="card-title">
            Data Department
        </h3>

        <a href="{{ route('departments.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>
            Tambah Department

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped datatable">

            <thead class="table-dark">

                <tr>

                    <th width="60">No</th>
                    <th>Nama Department</th>
                    <th>Deskripsi</th>
                    <th width="170" class="text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($departments as $department)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $department->name }}</td>

                    <td>{{ $department->description }}</td>

                    <td class="text-center">

                        <a href="{{ route('departments.edit', $department->id) }}"
                           class="btn btn-warning btn-sm"
                           title="Edit">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form action="{{ route('departments.destroy', $department->id) }}"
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

                    <td colspan="4" class="text-center text-muted">

                        <i class="fas fa-folder-open"></i>
                        Belum ada data Department.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop