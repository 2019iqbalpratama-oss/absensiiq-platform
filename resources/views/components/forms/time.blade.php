@props([
    'name',
    'label' => '',
    'value' => '',
    'required' => false,
])

<div class="form-group mb-3">

    @if($label)

        <label>

            {{ $label }}

            @if($required)

                <span class="text-danger">*</span>

            @endif

        </label>

    @endif

    <input
        type="time"

        name="{{ $name }}"

        value="{{ old($name,$value) }}"

        @if($required) required @endif

        {{ $attributes->merge([
            'class'=>'form-control '.($errors->has($name)?'is-invalid':'')
        ]) }}
    >

    @error($name)

        <div class="invalid-feedback">

            {{ $message }}

        </div>

    @enderror

</div>