@extends('adminlte::page')

@section('title', 'Master Branch')

@section('content')

<x-layout.page-header
    title="Master Branch"
    subtitle="Kelola data cabang perusahaan"
    icon="fas fa-code-branch">

    <a href="{{ route('branches.create') }}"
       class="btn btn-primary">

        <i class="fas fa-plus mr-1"></i>

        Tambah Branch

    </a>

</x-layout.page-header>

@if(session('success'))

    <x-ui.alert type="success">

        {{ session('success') }}

    </x-ui.alert>

@endif

<x-ui.card
    title="Data Branch"
    icon="fas fa-code-branch">

    <form
        action="{{ route('branches.index') }}"
        method="GET"
        class="mb-3">

        <x-forms.search
            name="search"
            placeholder="Cari branch..."
        />

    </form>

    <x-ui.table>

        <thead>

            <tr>

                <th width="60">No</th>

                <th>Company</th>

                <th>Code</th>

                <th>Branch</th>

                <th>City</th>

                <th>Radius</th>

                <th>Head Office</th>

                <th>Status</th>

                <th width="170" class="text-center">

                    Action

                </th>

            </tr>

        </thead>

        <tbody>

        @forelse($branches as $branch)

            <tr>

                <td>

                    {{ $branches->firstItem() + $loop->index }}

                </td>

                <td>

                    {{ $branch->company->name }}

                </td>

                <td>

                    <strong>

                        {{ $branch->code }}

                    </strong>

                </td>

                <td>

                    {{ $branch->name }}

                </td>

                <td>

                    {{ $branch->city ?? '-' }}

                </td>

                <td>

                    {{ number_format($branch->radius) }} m

                </td>

                <td>

                    @if($branch->is_head_office)

                        <x-ui.badge
                            variant="primary"
                            icon="fas fa-building">

                            Head Office

                        </x-ui.badge>

                    @else

                        <x-ui.badge
                            variant="secondary">

                            Branch

                        </x-ui.badge>

                    @endif

                </td>

                <td>

                    <x-table.status
                        :value="$branch->is_active"
                    />

                </td>

                <td class="text-center">

                    <x-table.action
                        :show="route('branches.show',$branch)"
                        :edit="route('branches.edit',$branch)"
                        :delete="route('branches.destroy',$branch)"
                    />

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="9">

                    <x-ui.empty-state
                        title="Belum Ada Branch"
                        description="Silakan tambahkan branch pertama."
                    />

                </td>

            </tr>

        @endforelse

        </tbody>

    </x-ui.table>

    <div class="mt-3">

        {{ $branches->links() }}

    </div>

</x-ui.card>

@endsection