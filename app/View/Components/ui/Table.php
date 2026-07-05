@props([
    'striped' => true,
    'hover' => true,
    'bordered' => true,
])

@php

$class = 'table';

if($striped) $class .= ' table-striped';

if($hover) $class .= ' table-hover';

if($bordered) $class .= ' table-bordered';

@endphp

<div class="table-responsive">

    <table
        {{ $attributes->merge([
            'class' => $class
        ]) }}
    >

        {{ $slot }}

    </table>

</div>