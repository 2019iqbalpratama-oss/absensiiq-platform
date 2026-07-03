@extends('adminlte::page')

@section('title', 'Detail Company')

@section('content')

<x-layout.page-header
    title="Detail Company"
    icon="fas fa-building">

    <a href="{{ route('companies.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Kembali

    </a>

    <a href="{{ route('companies.edit', $company) }}"
       class="btn btn-warning ml-2">

        <i class="fas fa-edit"></i>

        Edit

    </a>

</x-layout.page-header>

<x-ui.card
    title="Informasi Company"
    icon="fas fa-building">

    <div class="row">

        <div class="col-md-3 text-center">

            <x-table.avatar
                :src="$company->logo"
                :name="$company->name"
                size="150"/>

            <h4 class="mt-3">

                {{ $company->name }}

            </h4>

            <x-table.status
                :value="$company->is_active"/>

        </div>

        <div class="col-md-9">

            <table class="table table-bordered">

                <tbody>

                    <tr>
                        <th width="220">Company Code</th>
                        <td>{{ $company->code }}</td>
                    </tr>

                    <tr>
                        <th>Company Name</th>
                        <td>{{ $company->name }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $company->email ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Phone</th>
                        <td>{{ $company->phone ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Website</th>
                        <td>

                            @if($company->website)

                                <a href="{{ $company->website }}"
                                   target="_blank">

                                    {{ $company->website }}

                                </a>

                            @else

                                -

                            @endif

                        </td>
                    </tr>

                    <tr>
                        <th>Address</th>
                        <td>{{ $company->address ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>City</th>
                        <td>{{ $company->city ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Province</th>
                        <td>{{ $company->province ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Postal Code</th>
                        <td>{{ $company->postal_code ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Country</th>
                        <td>{{ $company->country ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Timezone</th>
                        <td>{{ $company->timezone ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Created At</th>
                        <td>{{ $company->created_at?->format('d M Y H:i') }}</td>
                    </tr>

                    <tr>
                        <th>Updated At</th>
                        <td>{{ $company->updated_at?->format('d M Y H:i') }}</td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</x-ui.card>

@stop