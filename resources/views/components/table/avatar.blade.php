@props([
    'src' => null,
    'name' => '',
    'size' => 45,
])

@if($src)

    <img
        src="{{ asset('storage/' . $src) }}"
        alt="{{ $name }}"
        width="{{ $size }}"
        height="{{ $size }}"
        class="img-circle elevation-2"
        style="object-fit: cover;"
    >

@else

    <img
        src="https://ui-avatars.com/api/?name={{ urlencode($name) }}&background=0D6EFD&color=FFFFFF&bold=true"
        alt="{{ $name }}"
        width="{{ $size }}"
        height="{{ $size }}"
        class="img-circle elevation-2"
    >

@endif