@props([
    'title' => '',
    'icon' => null,
])

<div class="card shadow-sm">

    @if($title)

        <div class="card-header">

            <h3 class="card-title">

                @if($icon)

                    <i class="{{ $icon }} mr-2"></i>

                @endif

                {{ $title }}

            </h3>

            @isset($tools)

                <div class="card-tools">

                    {{ $tools }}

                </div>

            @endisset

        </div>

    @endif

    <div class="card-body">

        {{ $slot }}

    </div>

</div>