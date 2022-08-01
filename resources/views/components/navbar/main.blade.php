<x-larastrap::navbar id="header" classes="site" title_link="/" icon="<x-icon-AddisonHere-horizontal-primary/>" :options="[
    'Tutor' => ['slug' => 'tutor'],
    'Tutee' => ['slug' => 'tutee', ],
    'Log In' => ['slug' => 'login', 'authenticated' => false],
    '+ Sign Up' => ['slug' => 'register', 'authenticated' => false],
    'Account' => ['slug' => 'dashboard', 'authenticated' => true, 'children' => [
        'Dashboard' => ['slug' => 'dashboard'],
        'Log Out' => ['slug' => 'logout'],
    ],
    ],
]" />