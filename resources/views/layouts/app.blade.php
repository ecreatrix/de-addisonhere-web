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

        @if ( $__env->yieldContent( 'admin' ) ) 
            <link href="{{ mix('/styles/admin.css') }}" rel="stylesheet" crossorigin="anonymous">

            <!-- Material Icons -->
            <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
        @else
            <link href="{{ mix('/styles/app.css') }}" rel="stylesheet" crossorigin="anonymous">
        @endif
    </head>
    <body class="d-flex flex-column h-100 @yield('page-class' )@yield('slug', \Illuminate\Support\Str::slug( $__env->yieldContent( 'title' ) ) )@if( $__env->yieldContent( 'admin' ) ) admin @endif">
        <div class="main-content flex-shrink-0">
            @if ( $__env->yieldContent( 'admin' ) ) 
                <x-navbar.dashboard></x-navbar.dashboard>
            @else
                <x-navbar.main></x-navbar.main>
            @endif

            @if ( $__env->yieldContent( 'admin' ) ) 
                <x-navbar.sidebar></x-navbar.sidebar>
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

        
        @if ( ! $__env->yieldContent( 'admin' ) ) 
            @include('layouts.footer')
        @else
            <script src="{{ asset('assets') }}/js/plugins/chartjs.min.js"></script>
            <script>
              var ctx = document.getElementById("chart-bars").getContext("2d");

              new Chart(ctx, {
                  type: "bar",
                  data: {
                      labels: ["M", "T", "W", "T", "F", "S", "S"],
                      datasets: [{
                          label: "Sales",
                          tension: 0.4,
                          borderWidth: 0,
                          borderRadius: 4,
                          borderSkipped: false,
                          backgroundColor: "rgba(255, 255, 255, .8)",
                          data: [50, 20, 10, 22, 50, 10, 40],
                          maxBarThickness: 6
                      }, ],
                  },
                  options: {
                      responsive: true,
                      maintainAspectRatio: false,
                      plugins: {
                          legend: {
                              display: false,
                          }
                      },
                      interaction: {
                          intersect: false,
                          mode: 'index',
                      },
                      scales: {
                          y: {
                              grid: {
                                  drawBorder: false,
                                  display: true,
                                  drawOnChartArea: true,
                                  drawTicks: false,
                                  borderDash: [5, 5],
                                  color: 'rgba(255, 255, 255, .2)'
                              },
                              ticks: {
                                  suggestedMin: 0,
                                  suggestedMax: 500,
                                  beginAtZero: true,
                                  padding: 10,
                                  font: {
                                      size: 14,
                                      weight: 300,
                                      family: "Roboto",
                                      style: 'normal',
                                      lineHeight: 2
                                  },
                                  color: "#fff"
                              },
                          },
                          x: {
                              grid: {
                                  drawBorder: false,
                                  display: true,
                                  drawOnChartArea: true,
                                  drawTicks: false,
                                  borderDash: [5, 5],
                                  color: 'rgba(255, 255, 255, .2)'
                              },
                              ticks: {
                                  display: true,
                                  color: '#f8f9fa',
                                  padding: 10,
                                  font: {
                                      size: 14,
                                      weight: 300,
                                      family: "Roboto",
                                      style: 'normal',
                                      lineHeight: 2
                                  },
                              }
                          },
                      },
                  },
              });


              var ctx2 = document.getElementById("chart-line").getContext("2d");

              new Chart(ctx2, {
                  type: "line",
                  data: {
                      labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                      datasets: [{
                          label: "Mobile apps",
                          tension: 0,
                          borderWidth: 0,
                          pointRadius: 5,
                          pointBackgroundColor: "rgba(255, 255, 255, .8)",
                          pointBorderColor: "transparent",
                          borderColor: "rgba(255, 255, 255, .8)",
                          borderColor: "rgba(255, 255, 255, .8)",
                          borderWidth: 4,
                          backgroundColor: "transparent",
                          fill: true,
                          data: [50, 40, 300, 320, 500, 350, 200, 230, 500],
                          maxBarThickness: 6

                      }],
                  },
                  options: {
                      responsive: true,
                      maintainAspectRatio: false,
                      plugins: {
                          legend: {
                              display: false,
                          }
                      },
                      interaction: {
                          intersect: false,
                          mode: 'index',
                      },
                      scales: {
                          y: {
                              grid: {
                                  drawBorder: false,
                                  display: true,
                                  drawOnChartArea: true,
                                  drawTicks: false,
                                  borderDash: [5, 5],
                                  color: 'rgba(255, 255, 255, .2)'
                              },
                              ticks: {
                                  display: true,
                                  color: '#f8f9fa',
                                  padding: 10,
                                  font: {
                                      size: 14,
                                      weight: 300,
                                      family: "Roboto",
                                      style: 'normal',
                                      lineHeight: 2
                                  },
                              }
                          },
                          x: {
                              grid: {
                                  drawBorder: false,
                                  display: false,
                                  drawOnChartArea: false,
                                  drawTicks: false,
                                  borderDash: [5, 5]
                              },
                              ticks: {
                                  display: true,
                                  color: '#f8f9fa',
                                  padding: 10,
                                  font: {
                                      size: 14,
                                      weight: 300,
                                      family: "Roboto",
                                      style: 'normal',
                                      lineHeight: 2
                                  },
                              }
                          },
                      },
                  },
              });

              var ctx3 = document.getElementById("chart-line-tasks").getContext("2d");

              new Chart(ctx3, {
                  type: "line",
                  data: {
                      labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                      datasets: [{
                          label: "Mobile apps",
                          tension: 0,
                          borderWidth: 0,
                          pointRadius: 5,
                          pointBackgroundColor: "rgba(255, 255, 255, .8)",
                          pointBorderColor: "transparent",
                          borderColor: "rgba(255, 255, 255, .8)",
                          borderWidth: 4,
                          backgroundColor: "transparent",
                          fill: true,
                          data: [50, 40, 300, 220, 500, 250, 400, 230, 500],
                          maxBarThickness: 6

                      }],
                  },
                  options: {
                      responsive: true,
                      maintainAspectRatio: false,
                      plugins: {
                          legend: {
                              display: false,
                          }
                      },
                      interaction: {
                          intersect: false,
                          mode: 'index',
                      },
                      scales: {
                          y: {
                              grid: {
                                  drawBorder: false,
                                  display: true,
                                  drawOnChartArea: true,
                                  drawTicks: false,
                                  borderDash: [5, 5],
                                  color: 'rgba(255, 255, 255, .2)'
                              },
                              ticks: {
                                  display: true,
                                  padding: 10,
                                  color: '#f8f9fa',
                                  font: {
                                      size: 14,
                                      weight: 300,
                                      family: "Roboto",
                                      style: 'normal',
                                      lineHeight: 2
                                  },
                              }
                          },
                          x: {
                              grid: {
                                  drawBorder: false,
                                  display: false,
                                  drawOnChartArea: false,
                                  drawTicks: false,
                                  borderDash: [5, 5]
                              },
                              ticks: {
                                  display: true,
                                  color: '#f8f9fa',
                                  padding: 10,
                                  font: {
                                      size: 14,
                                      weight: 300,
                                      family: "Roboto",
                                      style: 'normal',
                                      lineHeight: 2
                                  },
                              }
                          },
                      },
                  },
              });
          </script>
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
