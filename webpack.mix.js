const mix = require( 'laravel-mix');
require( 'laravel-mix-copy-watched' );
require( 'laravel-mix-stylelint' );

mix
    .js( 'resources/scripts/app.jsx', 'public/scripts').react()
    .js( 'resources/scripts/admin.jsx', 'public/scripts').react()
    .sourceMaps().version();

mix
    .options( {
        postCss: [
          require( 'autoprefixer' ),
        ],
        processCssUrls: false,
        purifyCss: false
    })
    //.sourceMaps(false, 'source-map')
    .sass( 'resources/styles/app.scss', 'public/styles' )
    .sass( 'resources/styles/admin.scss', 'public/styles' )
    .stylelint()
    .sourceMaps().version();

mix
    .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.min.js.map', 'public/scripts/library' )
    .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js.map', 'public/scripts/library' )
    .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.min.js', 'public/scripts/library' )
    .copyWatched( 'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js', 'public/scripts/library' )
    .copyWatched( 'node_modules/popper.js/dist/popper.min.js', 'public/scripts/library' )
    .copyWatched( 'node_modules/@fortawesome/fontawesome-pro/webfonts/*', 'public/webfonts' )
    .copyWatched( 'resources/images/**', 'public/images' );

if ( ! mix.inProduction()) {
    mix.webpackConfig({
        devtool: 'inline-source-map'
    })
}

mix.browserSync({
    open: 'external',
    host: process.env.APP_URL,
    proxy: process.env.APP_URL,
    files: [
        'app/**/*.php',
        'resources/views/**/*.php',
        'public/**/*.(css|js)',
    ],
    // Option to open in non default OS browser.
    // browser: "firefox",
    notify: false
})