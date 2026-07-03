<div class="row">

    <div class="col-md-8">

        <x-ui.card
            title="Informasi Branch"
            icon="fas fa-code-branch">

            <div class="row">

                <div class="col-md-6">

                    <x-forms.select
                        name="company_id"
                        label="Company"
                        icon="fas fa-building"
                        :options="$companies->pluck('name','id')"
                        :value="$branch->company_id ?? ''"
                        required
                    />

                </div>

                <div class="col-md-6">

                    <x-forms.input
                        name="code"
                        label="Branch Code"
                        icon="fas fa-barcode"
                        placeholder="CBG001"
                        :value="$branch->code ?? ''"
                        required
                    />

                </div>

            </div>

            <x-forms.input
                name="name"
                label="Branch Name"
                icon="fas fa-code-branch"
                placeholder="Cabang Jakarta"
                :value="$branch->name ?? ''"
                required
            />

            <div class="row">

                <div class="col-md-6">

                    <x-forms.input
                        name="email"
                        type="email"
                        label="Email"
                        icon="fas fa-envelope"
                        :value="$branch->email ?? ''"
                    />

                </div>

                <div class="col-md-6">

                    <x-forms.input
                        name="phone"
                        label="Phone"
                        icon="fas fa-phone"
                        :value="$branch->phone ?? ''"
                    />

                </div>

            </div>

            <x-forms.textarea
                name="address"
                label="Address"
                rows="3"
                :value="$branch->address ?? ''"
            />

            <div class="row">

                <div class="col-md-4">

                    <x-forms.input
                        name="city"
                        label="City"
                        icon="fas fa-city"
                        :value="$branch->city ?? ''"
                    />

                </div>

                <div class="col-md-4">

                    <x-forms.input
                        name="province"
                        label="Province"
                        icon="fas fa-map"
                        :value="$branch->province ?? ''"
                    />

                </div>

                <div class="col-md-4">

                    <x-forms.input
                        name="postal_code"
                        label="Postal Code"
                        icon="fas fa-mail-bulk"
                        :value="$branch->postal_code ?? ''"
                    />

                </div>

            </div>

        </x-ui.card>

    </div>

    <div class="col-md-4">

        <x-ui.card
            title="Geofence"
            icon="fas fa-map-marker-alt">

            <x-forms.input
                name="latitude"
                label="Latitude"
                icon="fas fa-location-arrow"
                :value="$branch->latitude ?? ''"
            />

            <x-forms.input
                name="longitude"
                label="Longitude"
                icon="fas fa-location-arrow"
                :value="$branch->longitude ?? ''"
            />

            <x-forms.input
                name="radius"
                type="number"
                label="Radius (Meter)"
                icon="fas fa-bullseye"
                :value="$branch->radius ?? 100"
            />

            <x-forms.switch
                name="is_head_office"
                label="Head Office"
                :checked="$branch->is_head_office ?? false"
            />

            <x-forms.switch
                name="is_active"
                label="Active"
                :checked="$branch->is_active ?? true"
            />

        </x-ui.card>

    </div>

</div>

<div class="mt-3">

    <x-ui.button
        variant="primary"
        icon="fas fa-save">

        Simpan

    </x-ui.button>

    <a
        href="{{ route('branches.index') }}"
        class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Kembali

    </a>

</div>