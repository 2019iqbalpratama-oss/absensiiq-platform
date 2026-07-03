@props([
    'name',
    'label' => '',
    'checked' => false,
])

<div class="form-check mb-3">

    <input
        type="checkbox"

        id="{{ $name }}"

        name="{{ $name }}"

        value="1"

        @checked(old($name,$checked))

        {{ $attributes->merge([
            'class'=>'form-check-input'
        ]) }}
    >

    <label
        class="form-check-label"
        for="{{ $name }}">

        {{ $label }}

    </label>

</div>