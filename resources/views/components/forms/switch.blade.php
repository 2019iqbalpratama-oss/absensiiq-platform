@props([
    'name',
    'label' => '',
    'checked' => false,
])

<div class="form-group mb-3">

    <div class="custom-control custom-switch">

        <input
            type="checkbox"
            id="{{ $name }}"
            name="{{ $name }}"
            value="1"

            @checked(old($name, $checked))

            {{ $attributes->merge([
                'class' => 'custom-control-input'
            ]) }}
        >

        <label
            class="custom-control-label"
            for="{{ $name }}">

            {{ $label }}

        </label>

    </div>

</div>