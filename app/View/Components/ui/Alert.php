@props([
    'type' => 'success',
    'dismissible' => true,
    'icon' => null,
])

@php

$icons = [
    'success' => 'fas fa-check-circle',
    'danger' => 'fas fa-times-circle',
    'warning' => 'fas fa-exclamation-triangle',
    'info' => 'fas fa-info-circle',
];

@endphp

<div
    {{ $attributes->merge([
        'class' => 'alert alert-'.$type.($dismissible ? ' alert-dismissible fade show' : '')
    ]) }}
>

    <i class="{{ $icon ?? $icons[$type] }}"></i>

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