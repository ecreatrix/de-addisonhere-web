<x-larastrap::navbar id="header" classes="user" title_link="/" icon="<x-icon-AddisonHere-horizontal-primary/>" :options="[
    '{{ Auth::user()->full_name() }}' => ['slug' => 'dashboard', 'authenticated' => true, 'children' => [
        'Dashboard' => ['slug' => 'dashboard'],
        'Profile' => ['slug' => 'profile'],
        'Settings' => ['slug' => 'settings'],
        'Log Out' => ['slug' => 'logout'],
    ],
    ],
]" />