<!DOCTYPE html>
<html class="h-100" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title')</title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Lato:wght@100;400;600;700&display=swap" crossorigin="anonymous">
        <script src="https://kit.fontawesome.com/5ef88b4d32.js" type="text/javascript"></script>
        @if(false && App::environment(['local', 'staging'])) 
            <script src="https://cdn.jsdelivr.net/gh/underground-works/clockwork-browser@1/dist/toolbar.js"></script> 
        @endif

        <link href="{{ mix('/styles/app.css') }}" rel="stylesheet" crossorigin="anonymous">
    </head>
    <body class="d-flex flex-column h-100 @yield('slug', \Illuminate\Support\Str::slug( $__env->yieldContent( 'title' ) ) )">
        <div class="main-content flex-shrink-0">
            <x-larastrap::navbar id="header" image="images/AddisonHere_Hotizontal_Primary.svg" :options="[
                'Tutor' => 'home-tutor',
                'Tutee' => 'home-tutee',
                'Log In' => 'log-in',
                'Sign Up' => 'sign-up',
            ]" />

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

        <footer class="footer mt-auto py-3"><div class="container">
            <div class="row">
                <div class="col col-3">
                    <img src="images/AddisonHere_Hotizontal_Primary.svg" />
                    <span class="text-transform-uppercase">{{ str_replace(' ', '', env('APP_NAME', '') ) }}</span>
                </div>
                <div class="col col-9">
                    <div class="row">
                        <div class="col col-4">
                            <h4>Tutor</h4>
                            <a href="tutor">Become a Tutor</a>
                            <a href="assessment">Assessment</a>
                            <a href="earnings">Earnings</a>
                            <a href="location">Location</a>
                            <a href="help">Help</a>
                        </div>
                        <div class="col col-4">
                            <h4>Tutee</h4>
                            <a href="tutee">Find Your Tutor</a>
                            <a href="profile">Profile</a>
                            <a href="fees">Fees</a>
                            <a href="location">Location</a>
                            <a href="help">Help</a>
                        </div>
                        <div class="col col-4">
                            <h4>Addison<span class="text-white">Here</span></h4>
                            <a href="careers">Careers</a>
                            <a href="about-us">About Us</a>
                            <a href="contact-us">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div></footer>
        
        <script src="{{ mix('/scripts/app.js') }}" defer></script>
        <script src="{{ mix('/scripts/library/bootstrap.bundle.min.js') }}" defer></script>
        <!-- <script src="{{ mix('/scripts/library/bootstrap.min.js') }}" defer></script> -->
    </body>
</html>
