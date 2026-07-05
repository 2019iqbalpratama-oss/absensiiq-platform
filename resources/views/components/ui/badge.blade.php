@props([
    'variant' => 'primary',
    'icon' => null,
])

@php

$colors = [

    'primary' => 'primary',

    'success' => 'success',

    'danger' => 'danger',

    'warning' => 'warning',

    'info' => 'info',

    'secondary' => 'secondary',

    'dark' => 'dark',

];

@endphp

<span {{ $attributes->merge([
    'class' => 'badge badge-' . ($colors[$variant] ?? 'primary')
]) }}>

    @if($icon)

        <i class="{{ $icon }} mr-1"></i>

    @endif

    {{ $slot }}

</span>