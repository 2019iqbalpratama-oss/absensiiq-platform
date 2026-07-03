@props([
    'title',
    'subtitle'=>null,
    'icon'=>'fas fa-circle',
])

<div class="content-header">

<div class="container-fluid">

<div class="row mb-2">

<div class="col-sm-6">

<h1 class="m-0">

<i class="{{ $icon }}"></i>

{{ $title }}

</h1>

@if($subtitle)

<small class="text-muted">

{{ $subtitle }}

</small>

@endif

</div>

<div class="col-sm-6 text-right">

{{ $slot }}

</div>

</div>

</div>

</div>