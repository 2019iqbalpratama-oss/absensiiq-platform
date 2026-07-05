@props([
    'variant' => 'primary',
    'size' => null,
    'icon' => null,
    'type' => 'submit',
])

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => 'btn btn-'.$variant.($size ? ' btn-'.$size : '')
    ]) }}
>

    @if($icon)

        <i class="{{ $icon }} mr-1"></i>

    @endif

    {{ $slot }}

</button>