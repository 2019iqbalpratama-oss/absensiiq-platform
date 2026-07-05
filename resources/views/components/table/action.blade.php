@props([
    'show' => null,
    'edit' => null,
    'delete' => null,
])

<div class="btn-group" role="group">

    @if($show)

        <a href="{{ $show }}"
           class="btn btn-info btn-sm"
           title="Detail">

            <i class="fas fa-eye"></i>

        </a>

    @endif

    @if($edit)

        <a href="{{ $edit }}"
           class="btn btn-warning btn-sm"
           title="Edit">

            <i class="fas fa-edit"></i>

        </a>

    @endif

    @if($delete)

        <form
            action="{{ $delete }}"
            method="POST"
            class="d-inline delete-form">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="btn btn-danger btn-sm"
                title="Hapus">

                <i class="fas fa-trash"></i>

            </button>

        </form>

    @endif

</div>