@props([
    'name',
    'label' => '',
    'options' => [],
    'selected' => '',
])

<div class="form-group mb-3">

    @if($label)
        <label for="{{ $name }}">
            {{ $label }}
        </label>
    @endif

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'form-control'.($errors->has($name) ? ' is-invalid' : '')
        ]) }}
    >

        <option value="">-- Pilih --</option>

        @foreach($options as $key => $value)

            <option
                value="{{ $key }}"
                @selected(old($name, $selected) == $key)
            >
                {{ $value }}
            </option>

        @endforeach

    </select>

    @error($name)

        <div class="invalid-feedback">

            {{ $message }}

        </div>

    @enderror

</div>