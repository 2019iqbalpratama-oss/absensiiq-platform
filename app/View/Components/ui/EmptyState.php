@props([
    'icon' => 'fas fa-folder-open',
    'title' => 'Belum ada data',
    'description' => '',
])

<div class="text-center py-5">

    <i class="{{ $icon }} fa-4x text-secondary mb-3"></i>

    <h5>

        {{ $title }}

    </h5>

    @if($description)

        <p class="text-muted">

            {{ $description }}

        </p>

    @endif

    {{ $slot }}

</div>