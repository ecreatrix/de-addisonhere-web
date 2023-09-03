<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/styles/app.css', 'resources/scripts/app.js'])

    <meta name="csrf_token" value="{{ csrf_token() }}"/>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;900&amp;display=swap" crossorigin="anonymous">

    <link rel="shortcut icon" href="{{ Vite::asset('resources/images/favicon.png') }}">
</head>
<body class="font-sans text-black antialiased leading-5">
    <div class="flex flex-col min-h-screen justify-between bg-center dark:bg-dots-darker dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500">
        @include('layouts.navigation')

        <!-- Page Content -->
        <main class="mb-auto selection:text-white mb-auto">
            @yield('content')
        </main>

        @include('layouts.footer')
    </div>

    @livewireScripts
</body>
</html>
