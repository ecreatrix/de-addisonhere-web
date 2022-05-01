const mix = require( 'laravel-mix' );
require( 'laravel-mix-stylelint' );
require( 'laravel-mix-copy-watched' );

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

mix.js('resources/scripts/app.js', 'public/scripts')
   .js('resources/scripts/cp.js', 'public/scripts')
  .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.min.js', '1stholly-theme/public/scripts/library' )
  .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js', '1stholly-theme/public/scripts/library' )
  .copyWatched( 'node_modules/popper.js/dist/popper.min.js', '1stholly-theme/public/scripts/library' )

mix.stylelint( { context: 'addisonhere-theme', files: [ 'resources/styles/**/*.scss' ] } )
  .sass( 'resources/styles/app.scss', 'public/styles' )
  .sass( 'resources/styles/cp.scss', 'public/styles' )

mix
  .copyWatched( 'resources/images/**', 'public/images' )

if (mix.inProduction()) {
   mix.version();
}

mix
   .setPublicPath( './public/' )
   .browserSync( {
      open: 'external',
      host: 'addisonhere.test',
      proxy: 'addisonhere.test',
      files: [ './**/*.php', './**/*.html', './**/*.scss', './**/*.js', './**/*.jsx' ],
  })

/*
 |--------------------------------------------------------------------------
 | Statamic Control Panel
 |--------------------------------------------------------------------------
 |
 | Feel free to add your own JS or CSS to the Statamic Control Panel.
 | https://statamic.dev/extending/control-panel#adding-css-and-js-assets
 |
 */

// mix.js('resources/js/cp.js', 'public/vendor/app/js')
//    .postCss('resources/css/cp.css', 'public/vendor/app/css', [
//     require('postcss-import'),
//     require('tailwindcss/nesting'),
//     require('tailwindcss'),
// ])
