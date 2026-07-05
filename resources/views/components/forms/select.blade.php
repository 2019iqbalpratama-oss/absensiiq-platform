@props([
    'name',
    'label' => '',
    'options' => [],
    'value' => '',
    'placeholder' => '-- Pilih Data --',
    'required' => false,
    'disabled' => false,
    'icon' => null,
])

<div class="form-group mb-3">

    @if($label)

        <label for="{{ $name }}" class="form-label">

            {{ $label }}

            @if($required)

                <span class="text-danger">*</span>

            @endif

        </label>

    @endif

    <div class="input-group">

        @if($icon)

            <div class="input-group-prepend">

                <span class="input-group-text">

                    <i class="{{ $icon }}"></i>

                </span>

            </div>

        @endif

        <select
            id="{{ $name }}"
            name="{{ $name }}"
            @if($required) required @endif
            @if($disabled) disabled @endif

            {{ $attributes->merge([
                'class' => 'form-control '.($errors->has($name) ? 'is-invalid' : '')
            ]) }}>

            <option value="">

                {{ $placeholder }}

            </option>

            @foreach($options as $key => $text)

                <option
                    value="{{ $key }}"
                    @selected(old($name, $value)==$key)>

                    {{ $text }}

                </option>

            @endforeach

        </select>

        @error($name)

            <div class="invalid-feedback">

                {{ $message }}

            </div>

        @enderror

    </div>

</div>