@extends('adminlte::page')

@section('title', 'Test Form Components')

@section('content')

<div class="container-fluid">

    <x-ui.card
        title="Testing Form Components"
        icon="fas fa-vial">

        <form>

            <x-forms.input
                name="code"
                label="Company Code"
                placeholder="ABS001"
                icon="fas fa-barcode"
                required
            />

            <x-forms.input
                name="name"
                label="Company Name"
                placeholder="ABSENSIIQ TECHNOLOGY"
                icon="fas fa-building"
            />

            <x-forms.input
                type="email"
                name="email"
                label="Email"
                placeholder="admin@absensiiq.com"
                icon="fas fa-envelope"
            />

            <x-forms.select
                name="country"
                label="Country"
                :options="[
                    'Indonesia' => 'Indonesia',
                    'Malaysia' => 'Malaysia',
                    'Singapore' => 'Singapore'
                ]"
                icon="fas fa-globe"
            />

            <x-forms.textarea
                name="address"
                label="Address"
                placeholder="Alamat perusahaan..."
            />

            <x-forms.date
                name="join_date"
                label="Join Date"
            />

            <x-forms.time
                name="start_time"
                label="Start Time"
            />

            <x-forms.switch
                name="is_active"
                label="Active Company"
                :checked="true"
            />

            <x-forms.checkbox
                name="agree"
                label="Saya setuju dengan syarat & ketentuan"
            />

            <x-forms.upload
                name="logo"
                label="Company Logo"
            />

            <x-ui.button
                variant="primary"
                icon="fas fa-save">

                Simpan

            </x-ui.button>

        </form>

    </x-ui.card>

</div>

@stop