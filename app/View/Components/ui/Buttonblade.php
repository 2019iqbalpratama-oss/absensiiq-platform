@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => null,
    'icon' => null,
    'outline' => false,
    'block' => false,
    'loading' => false,
])

@php

$class = $outline
    ? "btn btn-outline-{$variant}"
    : "btn btn-{$variant}";

if($size){
    $class .= " btn-{$size}";
}

if($block){
    $class .= " btn-block";
}

@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => $class
    ]) }}
>

    @if($loading)

        <span class="spinner-border spinner-border-sm mr-1"></span>

    @elseif($icon)

        <i class="{{ $icon }} mr-1"></i>

    @endif

    {{ $slot }}

</button>