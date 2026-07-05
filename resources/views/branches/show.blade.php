@extends('adminlte::page')

@section('title', 'Detail Branch')

@section('content')

<x-layout.page-header
    title="Detail Branch"
    subtitle="Informasi lengkap cabang"
    icon="fas fa-code-branch">

    <a href="{{ route('branches.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Kembali

    </a>

    <a href="{{ route('branches.edit', $branch) }}"
       class="btn btn-warning ml-2">

        <i class="fas fa-edit"></i>

        Edit

    </a>

</x-layout.page-header>

<x-ui.card
    title="Informasi Branch"
    icon="fas fa-code-branch">

    <div class="row">

        <div class="col-md-4">

            <table class="table table-bordered">

                <tr>
                    <th>Company</th>
                    <td>{{ $branch->company->name }}</td>
                </tr>

                <tr>
                    <th>Branch Code</th>
                    <td>{{ $branch->code }}</td>
                </tr>

                <tr>
                    <th>Branch Name</th>
                    <td>{{ $branch->name }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>

                        <x-table.status
                            :value="$branch->is_active"/>

                    </td>
                </tr>

                <tr>
                    <th>Head Office</th>
                    <td>

                        @if($branch->is_head_office)

                            <x-ui.badge
                                variant="primary">

                                Head Office

                            </x-ui.badge>

                        @else

                            <x-ui.badge
                                variant="secondary">

                                Branch

                            </x-ui.badge>

                        @endif

                    </td>
                </tr>

            </table>

        </div>

        <div class="col-md-8">

            <table class="table table-bordered">

                <tr>
                    <th width="220">Email</th>
                    <td>{{ $branch->email ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td>{{ $branch->phone ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td>{{ $branch->address ?? '-' }}</td>
                </tr>

                <tr>
                    <th>City</th>
                    <td>{{ $branch->city ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Province</th>
                    <td>{{ $branch->province ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Postal Code</th>
                    <td>{{ $branch->postal_code ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Latitude</th>
                    <td>{{ $branch->latitude ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Longitude</th>
                    <td>{{ $branch->longitude ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Radius</th>
                    <td>{{ number_format($branch->radius) }} Meter</td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $branch->created_at?->format('d M Y H:i') }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $branch->updated_at?->format('d M Y H:i') }}</td>
                </tr>

            </table>

        </div>

    </div>

</x-ui.card>

@endsection