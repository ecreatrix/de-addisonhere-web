@extends('layouts.app')

@section('title', 'Dashboard')
@section('admin', true)
@section('page-class', 'dashboard-page')

@section('content')
<div id="adminContent2">
    <aside id="sidenav-main" class="sidenav navbar navbar-vertical navbar-expand-md fixed-start">
        <nav id="navbar-navbar-dd47e21793c3e4493d24a10e132c93db" class="navbar navbar-light bg-light navbar-expand">
            <a class="navbar-brand" href="/"><x-icon-logo-horizontal /></a>

            <div class="links-container" id="navbar-dd47e21793c3e4493d24a10e132c93db">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown dashboard">
                        <a class="nav-link dropdownanable-link" role="button" data-bs-target="#admin-overview" aria-expanded="true"><span><i class="fa-solid fa-grid-horizontal"></i>Dashboard</span></a>
                        <div id="submenu-dashboard" class="submenu dashboard collapse show" style=""><ul class="navbar-nav">
                            <li class="nav-item dropdown-item profile">
                                <a class="nav-link dropdown-link collapsed" data-bs-target="#admin-profile"><span><i class="fa-solid fa-circle-user" ></i>Profile</span></a>
                            </li>
                            <li class="nav-item dropdown-item settings">
                                <a class="nav-link dropdown-link collapsed" data-bs-target="#admin-settings"><span><i class="fa-solid fa-gear" ></i>Settings</span></a>
                            </li>
                            <li class="nav-item dropdown-item log-out">
                                <a class="nav-link dropdown-link collapsed" data-bs-target="#logout"><span><i class="fa-solid fa-arrow-right-from-bracket"></i>Log Out</span></a>
                            </li>
                        </ul></div>
                    </li>
                    <li class="nav-item messages">
                        <a class="nav-link collapsed" data-bs-target="#admin-messages"><span><i class="fa-solid fa-comment"></i>Messages</span></a>
                    </li>
                    <li class="nav-item calendar">
                        <a class="nav-link collapsed" data-bs-target="#admin-calendar"><span><i class="fa-solid fa-calendar"></i>Calendar</span></a>
                    </li>
                </ul>

            </div>
        </nav>
    </aside>

    @livewire('dashboard.overview')
    @livewire('dashboard.profile')
    @livewire('dashboard.settings')
    @livewire('dashboard.messages')
    @livewire('dashboard.calendar')

    <script> 
        // Only allow currently closed sections to be clickable
        function handleClick(ev) {
            var classes = this.classList
            var target = this.getAttribute('data-bs-target')

            if( classes.contains( 'collapsed' ) ) {
                var parent = '#adminContent2'

                document.querySelectorAll( '.nav-link:not(.collapsed)' ).forEach( el=>el.classList.add( 'collapsed' ) )
                this.classList.remove('collapsed')
                    new bootstrap.Collapse(target, {
                      toggle: true,
                      parent,
                    })

                if( classes.contains( 'dropdownanable-link' ) ) {
                    // Opens submenu in sidebar
                    new bootstrap.Collapse('#submenu-dashboard', {
                      show: true,
                    })
                } else if( classes.contains( 'dropdown-link' ) ) {
                    // From submenu
                    console.log('dropdown')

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
