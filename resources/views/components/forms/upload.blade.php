@props([
    'name',
    'label' => '',
    'accept' => 'image/*',
    'required' => false,
    'preview' => null,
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

    <input
        type="file"
        id="{{ $name }}"
        name="{{ $name }}"
        accept="{{ $accept }}"

        @if($required)
            required
        @endif

        {{ $attributes->merge([
            'class' => 'form-control '.($errors->has($name) ? 'is-invalid' : '')
        ]) }}
    >

    @error($name)

        <div class="invalid-feedback">

            {{ $message }}

        </div>

    @enderror

    @if($preview)

        <div class="mt-3">

            <img
                src="{{ asset('storage/'.$preview) }}"
                alt="Preview"
                class="img-thumbnail"
                style="max-width:150px;">

        </div>

    @endif

</div>