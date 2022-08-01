<x-larastrap::navbar id="header" classes="site" title_link="/" icon="<x-icon-AddisonHere-horizontal-primary/>" :options="[
    'Tutor' => ['slug' => 'tutor' ],
    'Tutee' => ['slug' => 'tutee' ],
    'Log In' => ['slug' => 'login', 'authenticated' => false ],
    '+ Sign Up' => ['slug' => 'register', 'authenticated' => false ],
    '{{ Auth::user()->full_name() }}' => ['slug' => 'dashboard', 'authenticated' => true, 'children' => [
        'Dashboard' => ['slug' => '/dashboard'],
        'Profile' => ['slug' => '/profile'],
        'Settings' => ['slug' => '/settings'],
        'Log Out' => ['slug' => '/logout'],
    ],
    ],
]" />