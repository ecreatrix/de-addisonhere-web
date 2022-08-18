<!DOCTYPE html>
<html class="h-100" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
			<meta charset="utf-8">
			<meta name="viewport" content="width=device-width, initial-scale=1">
			<meta name="csrf-token" content="{{ csrf_token() }}">

			<title>@yield('title')</title>

			<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;900&display=swap" crossorigin="anonymous">
			@if(false && App::environment(['local', 'staging'])) 
					<script src="https://cdn.jsdelivr.net/gh/underground-works/clockwork-browser@1/dist/toolbar.js"></script> 
			@endif

			@livewireStyles

			@if ( $__env->yieldContent( 'admin' ) ) 
				<link href="{{ asset('/styles/admin.css.map') }}" rel="stylesheet" crossorigin="anonymous">
				<link href="{{ asset('/styles/admin.css') }}" rel="stylesheet" crossorigin="anonymous">

				<link rel="shortcut icon" href="{{ mix('/images/favicon-admin.png') }}">

				<!-- Material Icons -->
				<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
			@else
				<link href="{{ asset('/styles/app.css.map') }}" rel="stylesheet" crossorigin="anonymous">
				<link href="{{ asset('/styles/app.css') }}" rel="stylesheet" crossorigin="anonymous">

				<link rel="shortcut icon" href="{{ mix('/images/favicon.png') }}">
			@endif
	</head>
	<body class="d-flex flex-column h-100 @yield('page-class' ) @yield('slug', \Illuminate\Support\Str::slug( $__env->yieldContent( 'title' ) ) )@if( $__env->yieldContent( 'admin' ) ) admin @endif">
			<div class="top-content flex-shrink-0">
				@if ( $__env->yieldContent( 'admin' ) ) 
					<x-navbar.dashboard></x-navbar.dashboard>
				@else
					<x-navbar.main></x-navbar.main>
				@endif

				<main id="main" class="main-content">
					@if ( $__env->yieldContent( 'entry-block' ) ) 
							<div class="entry-block jumbotron" id="jumbotron-d821fafa9e12affa0d0b0246a1200d1c"><div class="container">
									<h1>@yield('entry-block')</h1>
							</div></div>
					@endif

					@yield('content')
				</main>
			</div>
			
			@if ( !$__env->yieldContent( 'admin' ) ) 
				@include('layouts.footer')
				<script src="https://kit.fontawesome.com/5ef88b4d32.js" type="text/javascript"></script>
			@endif

			@livewireScripts
			<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
			<script src="{{ mix('/scripts/app.js') }}" defer></script>
			<script src="{{ mix('/scripts/library/bootstrap.bundle.min.js') }}" defer></script>
			<!-- <script src="{{ mix('/scripts/library/bootstrap.min.js') }}" defer></script> -->
			
			<script async src="https://www.googletagmanager.com/gtag/js?id=G-19H861PWYR"></script>
			<script>
					window.dataLayer = window.dataLayer || [];
					function gtag(){dataLayer.push(arguments);}
					gtag('js', new Date());

					gtag('config', 'G-19H861PWYR');
			</script>
	</body>
</html>
