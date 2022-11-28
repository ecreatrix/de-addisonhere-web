const mix = require( 'laravel-mix');
require( 'laravel-mix-copy-watched' );
require( 'laravel-mix-stylelint' );

mix
    .sourceMaps()
    .js( 'resources/scripts/app.jsx', 'web/scripts').react()
    .js( 'resources/scripts/admin.jsx', 'web/scripts').react();

mix
    .options( {
        postCss: [
          require( 'autoprefixer' ),
        ],
        processCssUrls: false,
        purifyCss: false
    })
    //.sourceMaps(false, 'source-map')
    .sass( 'resources/styles/app.scss', 'web/styles' )
    .sass( 'resources/styles/admin.scss', 'web/styles' )
    .sourceMaps();

mix
    .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.min.js.map', 'web/scripts/library' )
    .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js.map', 'web/scripts/library' )
    .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.min.js', 'web/scripts/library' )
    .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js', 'web/scripts/library' )
    .copyWatched( 'node_modules/popper.js/dist/popper.min.js', 'web/scripts/library' )
    .copyWatched( 'node_modules/@fortawesome/fontawesome-pro/webfonts/*', 'web/webfonts' )
    .copyWatched( 'resources/images/**', 'web/images' );

mix.browserSync({
    proxy: process.env.APP_URL,
    files: [
        'app/**/*.php',
        'resources/views/**/*.php',
        'web/**/*.(css|js)',
    ],
    // Option to open in non default OS browser.
    // browser: "firefox",
    notify: false
})

mix.version()