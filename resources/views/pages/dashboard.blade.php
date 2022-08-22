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

                <a class="navbar-brand" href="/"><x-icon-logo-horizontal /></a>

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
                                <li class="nav-item dropdown-item log-out">
                                    <a class="nav-link dropdown-link collapsed" data-bs-target="#logout"><i class="fa-solid fa-arrow-right-from-bracket"></i><span>Log Out</span></a>
                                </li>
                            </ul></div>
                        </li>
                        <li class="nav-item accounts">
                            <a class="nav-link collapsed" data-bs-target="#admin-accounts"><i class="fa-solid fa-receipt"></i><span>Accounts</span></a>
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
    @livewire('dashboard.accounts')
    @livewire('dashboard.messages')
    @livewire('dashboard.calendar')

    <script> 
        // Only allow currently closed sections to be clickable
        function handleClick(ev) {
            var classes = this.classList
            var target = this.getAttribute('data-bs-target')

            if( classes.contains( 'collapsed' ) ) {
                var parent = '#adminContent'

                document.querySelectorAll( '.nav-link:not(.collapsed)' ).forEach( el=>el.classList.add( 'collapsed' ) )
                this.classList.remove('collapsed')
                    new bootstrap.Collapse(target, {
                      toggle: true,
                      parent,
                    })

                if( classes.contains( 'dropdownable-link' ) ) {
                    // Opens submenu in sidebar
                    new bootstrap.Collapse('#submenu-dashboard', {
                      show: true,
                    })
                } else if( classes.contains( 'dropdown-link' ) ) {
                    // From submenu
                    //console.log('dropdown')

                    //parent = false
                    //target = '#submenu-dashboard'

                    //new bootstrap.Collapse('#submenu-dashboard', {
                    //  open: true,
                    //})
                    new bootstrap.Collapse('#submenu-dashboard', {
                      show: true,
                    })
                } else {
                }
            }
        }
        
        window.onload = function() {
            var notCollapsed = document.querySelectorAll( '.nav-link:not(.collapsed)' )
            var dropdown = document.querySelectorAll( '.dropdown-item .nav-link:not(.collapsed)' )
            //console.log(notCollapsed)
            //console.log(dropdown)

            Array.prototype.forEach.call(document.querySelectorAll( '.nav-link' ), function(elem) { 
                elem.onclick = handleClick; 
            });

            document.querySelectorAll( '.dropdown-item .nav-link:not(.collapsed)' ).forEach.call(dropdown, function(elem) { 
                //elem.onclick = handleClick; 
            });
        }
    </script>
</div>
@stop
