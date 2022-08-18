<x-larastrap::navbar id="header" classes="user" title_link="/" collapse="never" :options="[
    '{{ Auth::user()->full_name() }}' => ['slug' => 'dashboard', 'authenticated' => true, 'children' => [
        'Dashboard' => ['slug' => '/dashboard'],
        'Profile' => ['slug' => '/dashboard#profile'],
        'Settings' => ['slug' => '/dashboard#settings'],
        'Log Out' => ['slug' => '/dashboard#logout'],
    ],
    ],
]" />