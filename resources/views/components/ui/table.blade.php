@props([
    'responsive' => true,
])

@if($responsive)

<div class="table-responsive">

@endif

<table {{ $attributes->merge([
    'class' => 'table table-bordered table-striped table-hover'
]) }}>

    {{ $slot }}

</table>

@if($responsive)

</div>

@endif