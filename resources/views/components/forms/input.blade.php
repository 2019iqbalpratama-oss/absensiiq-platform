@props([
    'name',
    'label' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'readonly' => false,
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

        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if($required) required @endif
            @if($readonly) readonly @endif
            @if($disabled) disabled @endif

            {{ $attributes->merge([
                'class' => 'form-control '.($errors->has($name) ? 'is-invalid' : '')
            ]) }}
        >

        @error($name)

            <div class="invalid-feedback">

                {{ $message }}

            </div>

        @enderror

    </div>

</div>