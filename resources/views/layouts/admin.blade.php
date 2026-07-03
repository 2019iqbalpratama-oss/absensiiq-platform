<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>

        @yield('title', 'ABSENSIIQ')

    </title>

    @include('layouts.styles')

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    {{-- Navbar --}}
    @include('layouts.navbar')

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Content --}}
    <main class="app-main">

        {{-- Header --}}
        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">

                        <h3 class="mb-0">

                            @yield('page-title')

                        </h3>

                    </div>

                    <div class="col-sm-6">

                        @hasSection('breadcrumb')

                            @yield('breadcrumb')

                        @endif

                    </div>

                </div>

            </div>

        </div>

        {{-- Body --}}
        <div class="app-content">

            <div class="container-fluid">

                @if(session('success'))

                    <div class="alert alert-success">

                        {{ session('success') }}

                    </div>

                @endif

                @if(session('error'))

                    <div class="alert alert-danger">

                        {{ session('error') }}

                    </div>

                @endif

                @yield('content')

            </div>

        </div>

    </main>

    {{-- Footer --}}
    @include('layouts.footer')

</div>

@include('layouts.scripts')

@stack('scripts')

</body>

</html>