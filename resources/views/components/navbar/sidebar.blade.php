<aside id="sidenav-main" class="sidenav navbar navbar-vertical navbar-expand-md fixed-start">
	<x-larastrap::navbar links_classes="sidebar-nav" title_link="/" collapse="never" icon="<x-icon-logo-horizontal />" show_container="false" :options="[
	    'Dashboard' => ['slug' => 'dashboard', 'authenticated' => true, 'pre' => '<span></span>', 'collapse' => 'true', 'children' => [
	        'Profile' => ['slug' => '/profile', 'pre' => '<span></span>' ],
	        'Settings' => ['slug' => '/settings', 'pre' => '<span></span>' ],
	        'Log Out' => ['slug' => '/logout', 'pre' => '<span></span>'],
	    ],
	    ],
	    'TEST' => ['slug' => 'dashboard', 'authenticated' => true, 'pre' => '<span></span>', 'children' => [
	        'Profile' => ['slug' => '/profile', 'pre' => '<span></span>' ],
	        'Settings' => ['slug' => '/settings', 'pre' => '<span></span>' ],
	        'Log Out' => ['slug' => '/logout', 'pre' => '<span></span>'],
	    ],
	    ],
    	'Messages' => ['slug' => 'messages', 'pre' => '<span></span>' ],
    	'Calendar' => ['slug' => 'calendar', 'pre' => '<span></span>' ],
	]" />
</aside>
