@extends('adminlte::page')

@section('title', 'Master Shift')

@section('content_header')
    <h1>Master Shift</h1>
@stop

@section('content')

<div class="card shadow">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h3 class="card-title">
            Data Shift
        </h3>

        <a href="{{ route('shifts.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>
            Tambah Shift

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped datatable">

            <thead class="table-dark">

                <tr>
                    <th width="60">No</th>
                    <th>Company</th>
                    <th>Kode</th>
                    <th>Nama Shift</th>
                    <th>Jam Kerja</th>
                    <th>Toleransi</th>
                    <th>Shift Malam</th>
                    <th>Status</th>
                    <th width="170" class="text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

            @forelse($shifts as $shift)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $shift->company->name }}</td>

                    <td>{{ $shift->code }}</td>

                    <td>{{ $shift->name }}</td>

                    <td>
                        {{ date('H:i', strtotime($shift->start_time)) }}
                        -
                        {{ date('H:i', strtotime($shift->end_time)) }}
                    </td>

                    <td>{{ $shift->late_tolerance }} Menit</td>

                    <td class="text-center">

                        @if($shift->is_night_shift)

                            <span class="badge badge-info">
                                Ya
                            </span>

                        @else

                            <span class="badge badge-secondary">
                                Tidak
                            </span>

                        @endif

                    </td>

                    <td class="text-center">

                        @if($shift->is_active)

                            <span class="badge badge-success">
                                Active
                            </span>

                        @else

                            <span class="badge badge-danger">
                                Non Active
                            </span>

                        @endif

                    </td>

                    <td class="text-center">

                        <a href="{{ route('shifts.edit', $shift->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form action="{{ route('shifts.destroy', $shift->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">

                                <i class="fas fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="9" class="text-center text-muted">

                        <i class="fas fa-folder-open"></i>

                        Belum ada data Shift.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop