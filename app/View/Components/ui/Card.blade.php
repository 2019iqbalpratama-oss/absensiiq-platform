@props([
    'title' => '',
    'icon' => null,
    'tools' => null,
])

<div {{ $attributes->merge(['class' => 'card shadow-sm']) }}>

    @if($title)

        <div class="card-header d-flex justify-content-between align-items-center">

            <h3 class="card-title mb-0">

                @if($icon)

                    <i class="{{ $icon }} mr-2"></i>

                @endif

                {{ $title }}

            </h3>

            @if($tools)

                {{ $tools }}

            @endif

        </div>

    @endif

    <div class="card-body">

        {{ $slot }}

    </div>

</div>