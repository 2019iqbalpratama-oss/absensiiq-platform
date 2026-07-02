<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'Absensi AI') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    @include('layouts.navbar')

    @include('layouts.sidebar')

    <main class="app-main">

        <div class="app-content p-3">

            {{-- Toast Notification --}}
            @include('layouts.partials.toast')

            @yield('content')

        </div>

    </main>

    @include('layouts.footer')

</div>

</body>

</html>