<!DOCTYPE html>
<html class="h-100" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title')</title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;900&display=swap" crossorigin="anonymous">
        <script src="https://kit.fontawesome.com/5ef88b4d32.js" type="text/javascript"></script>
        @if(false && App::environment(['local', 'staging'])) 
            <script src="https://cdn.jsdelivr.net/gh/underground-works/clockwork-browser@1/dist/toolbar.js"></script> 
        @endif

        @livewireStyles
        <link href="{{ mix('/styles/app.css') }}" rel="stylesheet" crossorigin="anonymous">
    </head>
    <body class="d-flex flex-column h-100 @yield('slug', \Illuminate\Support\Str::slug( $__env->yieldContent( 'title' ) ) )">
        <div class="main-content flex-shrink-0">
            @include('layouts.header')

            {{  clock($header) }}
            <main id="main">
                @if (isset($header))
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                @yield('content')
            </main>
        </div>

        @include('layouts.footer')

        @livewireScripts
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="{{ mix('/scripts/app.js') }}" defer></script>
        <script src="{{ mix('/scripts/library/bootstrap.bundle.min.js') }}" defer></script>
        <!-- <script src="{{ mix('/scripts/library/bootstrap.min.js') }}" defer></script> -->
    </body>
</html>
