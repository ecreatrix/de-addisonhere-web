<nav class="relative flex w-full flex-nowrap items-center justify-between bg-white py-2 text-black lg:flex-wrap lg:justify-start md:py-2" data-te-navbar-ref><div class="container my-0 py-0">
    <div class="flex w-full flex-wrap items-center justify-between px-3 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="ml-2 h-[40px] max-w-[300px] bg-red my-2">
            <a class="text-xl text-black block h-full" href="{{ route('home') }}">
                <x-logos.logo-horizontal-green-black class="block h-9 w-auto fill-current h-full w-full" />
            </a>
        </div>

        <!-- Hamburger button for mobile view -->
        <button class="ml-auto block border-0 bg-transparent px-2 text-black hover:no-underline hover:shadow-none focus:no-underline focus:shadow-none focus:outline-none focus:ring-0 lg:hidden" type="button" data-te-collapse-init data-te-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <!-- Hamburger icon -->
            <span class="[&>svg]:w-7">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-7 w-7">
                    <path fill-rule="evenodd" d="M3 6.75A.75.75 0 013.75 6h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 6.75zM3 12a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 12zm0 5.25a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75a.75.75 0 01-.75-.75z" clip-rule="evenodd" />
                </svg>
            </span>
        </button>

        <!-- Collapsible navbar -->
        <div id="mainNavbar" class="order-4 lg:order-3 !visible mt-2 hidden basis-[100%] items-center lg:mt-0 lg:!flex lg:basis-auto ml-auto flex flex-wrap text-sm" data-te-collapse-item>

            <!-- Nav links -->
            <div class="order-2 lg:order-1 ml-auto items-center basis-[100%] lg:basis-auto">
                <!-- Left links -->
                <ul class="list-style-none mr-auto flex pl-0 lg:mt-1" data-te-navbar-nav-ref>
                    <x-nav-link :href="route('tutor')" :active="request()->routeIs('tutor')">
                        {{ __('Tutor') }}
                    </x-nav-link>

                    <x-nav-link :href="route('tutee')" :active="request()->routeIs('tutee')">
                        {{ __('Tutee') }}
                    </x-nav-link>

                    <x-nav-link :href="route('filament.admin.auth.login')" :active="request()->routeIs('filament.admin.auth.login')">
                        {{ __('Log In') }}
                    </x-nav-link>

                    <x-nav-link class="text-green" Xhref="route('register')" Xactive="request()->routeIs('register')">
                        {{ __('+ SIGN UP') }}
                    </x-nav-link>
                </ul>
            </div>
        </div>
    </div></div>
</nav>
