<x-larastrap::navbar id="header" title_link="/" icon="<x-icon-AddisonHere-horizontal-primary/>" :options="[
    'Tutor' => ['slug' => 'tutor'],
    'Tutee' => ['slug' => 'tutee', ],
    'Log In' => ['slug' => 'log-in', 'authenticated' => false],
    '+ Sign Up' => ['slug' => 'sign-up', 'authenticated' => false],
    'Account' => ['slug' => 'dashboard', 'authenticated' => true, 'children' => [
        'Dashboard' => ['slug' => 'dashboard'],
        'Log Out' => ['slug' => 'logout'],
    ],
    ],
]" />