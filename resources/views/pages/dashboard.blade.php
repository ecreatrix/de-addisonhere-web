@extends('layouts.app')

@section('title', 'Dashboard')
@section('admin', true)
@section('page-class', 'dashboard-page')

@section('content')
    <div id="adminContent">
        <div class="navbar wrapper">
            <button class="navbar-toggler offcanvas-toggles" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidenav-main" aria-controls="sidenav-main"><span class="navbar-toggler-icon"></span></button>

            <aside id="sidenav-main" class="sidenav offcanvas-sm offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                <button type="button" class="btn-close offcanvas-toggles" data-bs-dismiss="offcanvas" data-bs-target="#sidenav-main" aria-label="Close"></button>

                <nav id="navbar-offcanvas" class="offcanvas-body">

                    <a class="navbar-brand" href="{{route('home')}}"><x-icon-logo-horizontal /></a>

                    <div class="links-container" id="navbar-dd47e21793c3e4493d24a10e132c93db">
                        <ul class="navbar-nav">
                            <li class="nav-item dropdown dashboard">
                                <a class="nav-link dropdownable-link" role="button" data-bs-target="#admin-overview" aria-expanded="true"><i class="fa-solid fa-grid-horizontal"></i><span>Dashboard</span></a>
                                <div id="submenu-dashboard" class="submenu dashboard collapse show" style=""><ul class="navbar-nav">
                                    <li class="nav-item dropdown-item profile">
                                        <a class="nav-link dropdown-link collapsed" data-bs-target="#admin-profile"><i class="fa-solid fa-circle-user" ></i><span>Profile</span></a>
                                    </li>
                                    <li class="nav-item dropdown-item settings">
                                        <a class="nav-link dropdown-link collapsed" data-bs-target="#admin-settings"><i class="fa-solid fa-gear" ></i><span>Settings</span></a>
                                    </li>
                                    @if( Illuminate\Support\Facades\Auth::user()->is_tutor() ) <li class="nav-item dropdown-item assessment">
                                        <a class="nav-link dropdown-link collapsed" data-bs-target="#admin-assessment"><i class="fa-solid fa-rectangle-list" ></i><span>Assessment</span></a>
                                    </li>@endif
                                    <li class="nav-item dropdown-item log-out">
                                        <a class="nav-link dropdown-link collapsed" href="/logout"><i class="fa-solid fa-arflex-right-from-bracket"></i><span>Log Out</span></a>
                                    </li>
                                </ul></div>
                            </li>
                            <li class="nav-item lessons">
                                <a class="nav-link collapsed" data-bs-target="#admin-lessons"><i class="fa-solid fa-receipt"></i><span>Lessons</span></a>
                            </li>
                            <li class="nav-item calendar">
                                <a class="nav-link collapsed" data-bs-target="#admin-calendar"><i class="fa-solid fa-calendar"></i><span>Calendar</span></a>
                            </li>
                            <li class="nav-item messages">
                                <a class="nav-link collapsed" data-bs-target="#admin-messages"><i class="fa-solid fa-comment"></i><span>Messages</span></a>
                            </li>
                        </ul>

                    </div>
                </nav>
            </aside>
        </div>

        @livewire('dashboard.overview')
        @livewire('dashboard.profile')
        @livewire('dashboard.settings')
        @livewire('dashboard.lessons')
        @livewire('dashboard.calendar')
        @livewire('dashboard.messages')

        @if( Illuminate\Support\Facades\Auth::user()->is_tutor() )<div id="admin-assessment" class="collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'assessment')) show @endif">
            <div class="layout-item">
                <h4>Settings</h4>

                 @livewire('tutor-assessment')
            </div>
        </div>@endif

    </div>
@stop
