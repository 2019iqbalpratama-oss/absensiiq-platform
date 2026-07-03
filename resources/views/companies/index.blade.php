@extends('adminlte::page')

@section('title', 'Master Company')

@section('content')

<x-layout.page-header
    title="Master Company"
    subtitle="Kelola data perusahaan"
    icon="fas fa-building">

    <a href="{{ route('companies.create') }}"
       class="btn btn-primary">

        <i class="fas fa-plus mr-1"></i>

        Tambah Company

    </a>

</x-layout.page-header>

@if(session('success'))

    <x-ui.alert type="success">

        {{ session('success') }}

    </x-ui.alert>

@endif

<x-ui.card
    title="Data Company"
    icon="fas fa-building">

    {{-- Search --}}
    <form
        method="GET"
        action="{{ route('companies.index') }}"
        class="mb-3">

        <x-forms.search
            name="search"
            placeholder="Cari company..."
        />

    </form>

    <x-ui.table>

        <thead>

            <tr>

                <th width="60">No</th>

                <th width="70">Logo</th>

                <th>Code</th>

                <th>Company</th>

                <th>Email</th>

                <th>Phone</th>

                <th>City</th>

                <th width="110">Status</th>

                <th width="170" class="text-center">

                    Action

                </th>

            </tr>

        </thead>

        <tbody>

        @forelse($companies as $company)

            <tr>

                <td>

                    {{ $companies->firstItem() + $loop->index }}

                </td>

                <td class="text-center">

                    <x-table.avatar
                        :src="$company->logo"
                        :name="$company->name"
                    />

                </td>

                <td>

                    <strong>

                        {{ $company->code }}

                    </strong>

                </td>

                <td>

                    {{ $company->name }}

                </td>

                <td>

                    {{ $company->email ?: '-' }}

                </td>

                <td>

                    {{ $company->phone ?: '-' }}

                </td>

                <td>

                    {{ $company->city ?: '-' }}

                </td>

                <td>

                    <x-table.status
                        :value="$company->is_active"
                    />

                </td>

                <td class="text-center">

                    <x-table.action

                        :show="route('companies.show',$company)"

                        :edit="route('companies.edit',$company)"

                        :delete="route('companies.destroy',$company)"

                    />

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="9">

                    <x-ui.empty-state
                        title="Belum Ada Company"
                        description="Silakan tambahkan company pertama."
                    />

                </td>

            </tr>

        @endforelse

        </tbody>

    </x-ui.table>

    <div class="mt-3">

        {{ $companies->links() }}

    </div>

</x-ui.card>

@endsection