@props([
    'name',
    'label' => '',
    'value' => '',
    'rows' => 4,
    'placeholder' => '',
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

    <textarea

        name="{{ $name }}"

        rows="{{ $rows }}"

        placeholder="{{ $placeholder }}"

        @if($required) required @endif

        {{ $attributes->merge([
            'class'=>'form-control '.($errors->has($name)?'is-invalid':'')
        ]) }}

>{{ old($name,$value) }}</textarea>

    @error($name)

        <div class="invalid-feedback">

            {{ $message }}

        </div>

    @enderror

</div>