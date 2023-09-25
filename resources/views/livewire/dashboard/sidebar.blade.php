<!-- Sidenav -->
<nav id="sidenav-1" class="sidenav-dashboard absolute py-4 left-0 top-0 z-[1035] h-full w-65 -translate-x-full overflow-hidden text-white bg-gray-700 shadow-[0_4px_12px_0_rgba(0,0,0,0.07),_0_2px_4px_rgba(0,0,0,0.05)] data-[te-Xsidenav-hidden='false']:translate-x-0" data-te-Xsidenav-init data-te-Xsidenav-hidden="false" data-te-Xsidenav-position="absolute">
    <a class="px-6 block border-l-4 w-full" href="{{ route('home') }}">
        <x-logos.logo-horizontal-green-white class="block h-9 w-auto fill-current w-full max-w-[200px]" />

        <div class="h-px border-b-1 border-white my-2 w-full" style="background: linear-gradient(to right, rgba(255, 255, 255, 0), white, rgba(255, 255, 255, 0));"></div>
    </a>
    <ul class="relative m-0 list-none px-[0.2rem]" data-te-sidenav-menu-ref>
        <li class="relative">
            <a class="flex cursor-pointer items-center truncate rounded-[5px] px-6 pt-4 text-[0.875rem] outline-none transition duration-300 ease-linear hover:bg-slate-50 hover:text-black hover:outline-none focus:bg-slate-50 focus:text-inherit focus:outline-none active:bg-slate-50 active:text-inherit active:outline-none data-[te-sidenav-state-active]:text-inherit data-[te-sidenav-state-focus]:outline-none motion-reduce:transition-none" data-te-sidenav-link-ref data-te-toggle="pill" data-te-target="#admin-overview" data-te-nav-active>

                <i class="fa-solid fa-grid-horizontal mr-4 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:text-gray-400"></i>

                <span>Dashboard</span>

                <span class="absolute right-0 ml-auto mr-[0.8rem] transition-transform duration-300 ease-linear motion-reduce:transition-none [&>svg]:text-white" data-te-sidenav-rotate-icon-ref>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </span>
            </a>

            <ul class="!visible relative m-0 hidden list-none p-0 data-[te-collapse-show]:block " data-te-sidenav-collapse-ref data-te-collapse-show>
                <li class="relative">
                    <a class="flex cursor-pointer items-center truncate rounded-[5px] py-1 pl-[3.4rem] pr-6 text-[0.78rem] outline-none transition duration-300 ease-linear hover:bg-slate-50 hover:text-black hover:outline-none focus:bg-slate-50 focus:text-inherit focus:outline-none active:bg-slate-50 active:text-inherit active:outline-none data-[te-sidenav-state-active]:text-inherit data-[te-sidenav-state-focus]:outline-none motion-reduce:transition-none" data-te-sidenav-link-ref
      data-te-toggle="pill"
      data-te-target="#tabs-home"
      data-te-nav-active
      role="tab"
      aria-controls="tabs-home"
      aria-selected="true">
                        <i class="fa-solid fa-circle-user mr-4 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:text-gray-400"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li class="relative">
                    <a class="flex cursor-pointer items-center truncate rounded-[5px] py-1 pl-[3.4rem] pr-6 text-[0.78rem] outline-none transition duration-300 ease-linear hover:bg-slate-50 hover:text-black hover:outline-none focus:bg-slate-50 focus:text-inherit focus:outline-none active:bg-slate-50 active:text-inherit active:outline-none data-[te-sidenav-state-active]:text-inherit data-[te-sidenav-state-focus]:outline-none motion-reduce:transition-none" data-te-sidenav-link-ref wire:click="setSection('settings')">
                        <i class="fa-solid fa-gear mr-4 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:text-gray-400"></i>
                        <span>Settings</span>
                    </a>
                </li>
                @if( Illuminate\Support\Facades\Auth::user()->is_tutor() )<li class="relative">
                    <a class="flex cursor-pointer items-center truncate rounded-[5px] py-1 pl-[3.4rem] pr-6 text-[0.78rem] outline-none transition duration-300 ease-linear hover:bg-slate-50 hover:text-black hover:outline-none focus:bg-slate-50 focus:text-inherit focus:outline-none active:bg-slate-50 active:text-inherit active:outline-none data-[te-sidenav-state-active]:text-inherit data-[te-sidenav-state-focus]:outline-none motion-reduce:transition-none" data-te-sidenav-link-ref wire:click="setSection('assessment')">
                        <i class="fa-solid fa-rectangle-list mr-4 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:text-gray-400" ></i>
                        <span>Assessment</span>
                    </a>
                </li>@endif
                <li class="relative">
                    <a class="flex cursor-pointer items-center truncate rounded-[5px] py-1 pl-[3.4rem] pr-6 text-[0.78rem] outline-none transition duration-300 ease-linear hover:bg-slate-50 hover:text-black hover:outline-none focus:bg-slate-50 focus:text-inherit focus:outline-none active:bg-slate-50 active:text-inherit active:outline-none data-[te-sidenav-state-active]:text-inherit data-[te-sidenav-state-focus]:outline-none motion-reduce:transition-none" href="{{ route('logout') }}" data-te-sidenav-link-ref >
                        <i class="fa-solid fa-arrow-right-from-bracket mr-4 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:text-gray-400"></i>
                        <span>Log Out</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="relative">
            <a class="flex cursor-pointer items-center truncate rounded-[5px] px-6 py-2 text-[0.875rem] outline-none transition duration-300 ease-linear hover:bg-slate-50 hover:text-black hover:outline-none focus:bg-slate-50 focus:text-inherit focus:outline-none active:bg-slate-50 active:text-inherit active:outline-none data-[te-sidenav-state-active]:text-inherit data-[te-sidenav-state-focus]:outline-none motion-reduce:transition-none relative overflow-hidden inline-block align-bottom" wire:click="setSection('lessons')"><i class="fa-solid fa-receipt mr-4 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:text-gray-400"></i><span>Lessons</span></a>
        </li>
        <li class="relative">
            <a class="flex cursor-pointer items-center truncate rounded-[5px] px-6 py-2 text-[0.875rem] outline-none transition duration-300 ease-linear hover:bg-slate-50 hover:text-black hover:outline-none focus:bg-slate-50 focus:text-inherit focus:outline-none active:bg-slate-50 active:text-inherit active:outline-none data-[te-sidenav-state-active]:text-inherit data-[te-sidenav-state-focus]:outline-none motion-reduce:transition-none relative overflow-hidden inline-block align-bottom" wire:click="setSection('calendar')"><i class="fa-solid fa-calendar mr-4 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:text-gray-400"></i><span>Calendar</span></a>
        </li>
        <li class="relative">
            <a class="flex cursor-pointer items-center truncate rounded-[5px] px-6 py-2 text-[0.875rem] outline-none transition duration-300 ease-linear hover:bg-slate-50 hover:text-black hover:outline-none focus:bg-slate-50 focus:text-inherit focus:outline-none active:bg-slate-50 active:text-inherit active:outline-none data-[te-sidenav-state-active]:text-inherit data-[te-sidenav-state-focus]:outline-none motion-reduce:transition-none relative overflow-hidden inline-block align-bottom" wire:click="setSection('messages')"><i class="fa-solid fa-comment mr-4 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:text-gray-400"></i><span>Messages</span></a>
        </li>
    </ul>

    <!-- Toggler -->
    <button class="hidden mt-10 inline-block rounded bg-primary px-6 py-2.5 text-xs font-medium uppercase leading-tight text-white shadow-md transition duration-150 ease-in-out hover:bg-primary-700 hover:shadow-lg focus:bg-primary-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-primary-800 active:shadow-lg" data-te-sidenav-toggle-ref data-te-target="#sidenav-1" aria-controls="#sidenav-1" aria-haspopup="true">
        <span class="block [&>svg]:h-5 [&>svg]:w-5 [&>svg]:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                <path fill-rule="evenodd" d="M3 6.75A.75.75 0 013.75 6h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 6.75zM3 12a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 12zm0 5.25a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75a.75.75 0 01-.75-.75z" clip-rule="evenodd" />
            </svg>
        </span>
    </button>
    <!-- Toggler -->

    <!--Tabs navigation-->
<ul
  class="mb-5 flex list-none flex-row flex-wrap border-b-0 pl-0"
  role="tablist"
  data-te-nav-ref>
  <li role="presentation">
    <a
      href="#tabs-home"
      class="my-2 block border-x-0 border-b-2 border-t-0 border-transparent px-7 pb-3.5 pt-4 text-xs font-medium uppercase leading-tight text-neutral-500 hover:isolate hover:border-transparent hover:bg-neutral-100 focus:isolate focus:border-transparent data-[te-nav-active]:border-primary data-[te-nav-active]:text-primary dark:text-neutral-400 dark:hover:bg-transparent dark:data-[te-nav-active]:border-primary-400 dark:data-[te-nav-active]:text-primary-400"
      data-te-toggle="pill"
      data-te-target="#tabs-home"
      data-te-nav-active
      role="tab"
      aria-controls="tabs-home"
      aria-selected="true"
      >Home</a
    >
  </li>
  <li role="presentation">
    <a
      href="#tabs-profile"
      class="my-2 block border-x-0 border-b-2 border-t-0 border-transparent px-7 pb-3.5 pt-4 text-xs font-medium uppercase leading-tight text-neutral-500 hover:isolate hover:border-transparent hover:bg-neutral-100 focus:isolate focus:border-transparent data-[te-nav-active]:border-primary data-[te-nav-active]:text-primary dark:text-neutral-400 dark:hover:bg-transparent dark:data-[te-nav-active]:border-primary-400 dark:data-[te-nav-active]:text-primary-400"
      data-te-toggle="pill"
      data-te-target="#tabs-profile"
      role="tab"
      aria-controls="tabs-profile"
      aria-selected="false"
      >Profile</a
    >
  </li>
  <li role="presentation">
    <a
      href="#tabs-messages"
      class="my-2 block border-x-0 border-b-2 border-t-0 border-transparent px-7 pb-3.5 pt-4 text-xs font-medium uppercase leading-tight text-neutral-500 hover:isolate hover:border-transparent hover:bg-neutral-100 focus:isolate focus:border-transparent data-[te-nav-active]:border-primary data-[te-nav-active]:text-primary dark:text-neutral-400 dark:hover:bg-transparent dark:data-[te-nav-active]:border-primary-400 dark:data-[te-nav-active]:text-primary-400"
      data-te-toggle="pill"
      data-te-target="#tabs-messages"
      role="tab"
      aria-controls="tabs-messages"
      aria-selected="false"
      >Messages</a
    >
  </li>
  <li role="presentation">
    <a
      href="#tabs-contact"
      class="disabled pointer-events-none my-2 block border-x-0 border-b-2 border-t-0 border-transparent bg-transparent px-7 pb-3.5 pt-4 text-xs font-medium uppercase leading-tight text-neutral-400 hover:isolate hover:border-transparent hover:bg-neutral-100 focus:isolate focus:border-transparent dark:text-neutral-600"
      data-te-toggle="pill"
      data-te-target="#tabs-contact"
      role="tab"
      aria-controls="tabs-contact"
      aria-selected="false"
      >Contact</a
    >
  </li>
</ul>

<!--Tabs content-->
<div class="mb-6">
  <div
    class="hidden opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block"
    id="admin-settings"
    role="tabpanel"
    aria-labelledby="tabs-home-tab"
    data-te-tab-active>
    Tab 1 content
  </div>
  <div
    class="hidden opacity-0 transition-opacity duration-150 ease-linear data-[te-tab-active]:block"
    id="tabs-profile"
    role="tabpanel"
    aria-labelledby="tabs-profile-tab">
    Tab 2 content
  </div>
  <div
    class="hidden opacity-0 transition-opacity duration-150 ease-linear data-[te-tab-active]:block"
    id="tabs-messages"
    role="tabpanel"
    aria-labelledby="tabs-profile-tab">
    Tab 3 content
  </div>
  <div
    class="hidden opacity-0 transition-opacity duration-150 ease-linear data-[te-tab-active]:block"
    id="tabs-contact"
    role="tabpanel"
    aria-labelledby="tabs-contact-tab">
    Tab 4 content
  </div>
</div>
</nav>
<!-- Sidenav -->
