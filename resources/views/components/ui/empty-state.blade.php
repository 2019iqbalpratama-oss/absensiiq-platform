@props([
    'title' => 'Tidak ada data',
    'description' => '',
    'icon' => 'fas fa-folder-open',
])

<div class="text-center py-5">

    <i class="{{ $icon }} fa-4x text-secondary mb-3"></i>

    <h4>

        {{ $title }}

    </h4>

    @if($description)

        <p class="text-muted">

            {{ $description }}

        </p>

    @endif

</div>