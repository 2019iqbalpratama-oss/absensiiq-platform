@props([
    'name' => 'search',
    'placeholder' => 'Cari data...',
])

<div class="form-group mb-3">

    <div class="input-group">

        <div class="input-group-prepend">

            <span class="input-group-text">

                <i class="fas fa-search"></i>

            </span>

        </div>

        <input
            type="text"
            name="{{ $name }}"
            value="{{ request($name) }}"
            placeholder="{{ $placeholder }}"

            {{ $attributes->merge([
                'class' => 'form-control'
            ]) }}
        >

    </div>

</div>