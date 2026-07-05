{{-- ==========================================================
| Company Form
| ABSENSIIQ HRIS
| Reusable Form Partial
========================================================== --}}

<div class="row">

    <div class="col-md-6">

        <x-forms.input
            name="code"
            label="Company Code"
            :value="$company->code ?? ''"
            placeholder="Contoh : ABS001"
            required
        />

    </div>

    <div class="col-md-6">

        <x-forms.input
            name="name"
            label="Company Name"
            :value="$company->name ?? ''"
            placeholder="Nama Perusahaan"
            required
        />

    </div>

</div>

<div class="row">

    <div class="col-md-6">

        <x-forms.input
            name="email"
            label="Email"
            type="email"
            :value="$company->email ?? ''"
            placeholder="company@email.com"
        />

    </div>

    <div class="col-md-6">

        <x-forms.input
            name="phone"
            label="Phone"
            :value="$company->phone ?? ''"
            placeholder="+62..."
        />

    </div>

</div>

<div class="row">

    <div class="col-md-12">

        <x-forms.input
            name="website"
            label="Website"
            type="url"
            :value="$company->website ?? ''"
            placeholder="https://example.com"
        />

    </div>

</div>

<div class="row">

    <div class="col-md-12">

        <x-forms.textarea
            name="address"
            label="Address"
            rows="3"
            :value="$company->address ?? ''"
        />

    </div>

</div>

<div class="row">

    <div class="col-md-4">

        <x-forms.input
            name="city"
            label="City"
            :value="$company->city ?? ''"
        />

    </div>

    <div class="col-md-4">

        <x-forms.input
            name="province"
            label="Province"
            :value="$company->province ?? ''"
        />

    </div>

    <div class="col-md-4">

        <x-forms.input
            name="postal_code"
            label="Postal Code"
            :value="$company->postal_code ?? ''"
        />

    </div>

</div>

<div class="row">

    <div class="col-md-6">

        <x-forms.input
            name="country"
            label="Country"
            :value="$company->country ?? 'Indonesia'"
        />

    </div>

    <div class="col-md-6">

        <x-forms.input
            name="timezone"
            label="Timezone"
            :value="$company->timezone ?? 'Asia/Jakarta'"
        />

    </div>

</div>

<div class="row">

    <div class="col-md-6">

        <label class="form-label">
            Company Logo
        </label>

        <input
            type="file"
            name="logo"
            class="form-control @error('logo') is-invalid @enderror"
            accept=".jpg,.jpeg,.png,.webp"
        >

        @error('logo')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        @if(isset($company) && $company->logo)

            <div class="mt-3">

                <img
                    src="{{ asset('storage/'.$company->logo) }}"
                    class="img-thumbnail"
                    width="120"
                >

            </div>

        @endif

    </div>

    <div class="col-md-6 d-flex align-items-center">

        <div class="form-check form-switch mt-4">

            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="form-check-input"
                @checked(old('is_active', $company->is_active ?? true))
            >

            <label class="form-check-label">

                Active Company

            </label>

        </div>

    </div>

</div>