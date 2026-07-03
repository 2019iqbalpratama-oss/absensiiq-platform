@props([
    'type' => 'success',
    'dismissible' => true,
])

<div class="alert alert-{{ $type }} {{ $dismissible ? 'alert-dismissible' : '' }}">

    {{ $slot }}

    @if($dismissible)

        <button
            type="button"
            class="close"
            data-dismiss="alert">

            <span>&times;</span>

        </button>

    @endif

</div>