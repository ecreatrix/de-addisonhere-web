const mix = require('laravel-mix');
require( 'laravel-mix-copy-watched' );
require( 'laravel-mix-stylelint' );

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix
	.js('resources/scripts/app.jsx', 'public/scripts').react()
	.sourceMaps();

mix
	.sass('resources/styles/app.scss', 'public/styles' )
	.sass('resources/styles/admin.scss', 'public/styles' )
	.options( {
		postCss: [
		  require( 'autoprefixer' ),
		],
		processCssUrls: false,
		purifyCss: false
	})
	.sourceMaps()

mix
	.copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.min.js', 'public/scripts/library' )
	.copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js', 'public/scripts/library' )
	.copyWatched( 'node_modules/popper.js/dist/popper.min.js', 'public/scripts/library' )
	.copyWatched( 'resources/images/**', 'public/images' );


mix.browserSync({
	proxy: process.env.APP_URL,
	files: [
		'resources/views/**/*.php',
		'public/**/*.(css|js)',
	],
	// Option to open in non default OS browser.
	// browser: "firefox",
	notify: false
})

mix.version()