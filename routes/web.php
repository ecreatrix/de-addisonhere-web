<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::group( [], function () {
    Route::match( 'get', '/', function () {
        return view( 'pages/home' );
    } );

    Route::match( 'get', '/careers', function () {
        return view( 'pages/careers' );
    } );

    Route::match( 'get', '/about', function () {
        return view( 'pages/about' );
    } );

    Route::match( 'get', '/contact', function () {
        return view( 'pages/contact' );
    } );

    Route::match( 'get', '/help-tutor', function () {
        return view( 'pages/help-tutor' );
    } );
    Route::match( 'get', '/help-tutee', function () {
        return view( 'pages/help-tutee' );
    } );

    Route::match( 'get', '/tutor', function () {
        return view( 'pages/home-tutor' );
    } );
    Route::match( 'get', '/tutee', function () {
        return view( 'pages/home-tutee' );
    } );

    Route::match( 'get', '/locations', function () {
        return view( 'pages/locations' );
    } );

    Route::match( 'get', '/assessment', function () {
        return view( 'pages/money-tutor' );
    } );
    //Route::match( 'post', '/store-input-fields', [TutorAssessmentController::class, 'store'] );

    Route::match( 'get', '/fees', function () {
        return view( 'pages/money-tutee' );
    } );

    //Route::match( 'get', '/sign-up', function () {
    //    return view( 'auth/sign-up' );
    //} );
    //Route::match( 'get', '/log-in', function () {
    //    return view( 'auth/log-in' );
    //} );

    //Route::match( 'get', '/dashboard', [CustomAuthController::class, 'dashboard'] );
    //Route::match( 'get', '/log-in', function () {
    //    return view( 'auth.log-in' );
    //} )->name( 'login' );
    //Route::match( 'post', '/custom-login', [CustomAuthController::class, 'customLogin'] )->name( 'login.custom' );

    //Route::match( 'get', '/sign-up', function () {
    //    return view( 'auth.sign-up' );
    //} )->name( 'register.render' );

    //Route::match( 'post', '/sign-up', [Login::class, 'store'] )->name( 'login.store' );
    //Route::match( 'post', '/custom-registration', [CustomAuthController::class, 'customRegistration'] )->name( 'register.custom' );
    //Route::match( 'get', '/signout', [CustomAuthController::class, 'signOut'] )->name( 'signout' );

} );

Route::middleware( 'auth' )->group( function () {
    Route::get( '/dashboard', function () {
        return view( 'dashboard.admin' );
    } )->name( 'dashboard' );

    Route::match( 'get', '/dashboard-admin', function () {
        return view( 'dashboard/admin' );
    } )->name( 'dashboard.admin' );
    Route::match( 'get', '/dashboard-tutor', function () {
        return view( 'dashboard/tutor' );
    } )->name( 'dashboard.tutor' );
    Route::match( 'get', '/dashboard-tutee', function () {
        return view( 'dashboard/tutee' );
    } )->name( 'dashboard.tutee' );

    Route::get( '/mailable', function () {
        return new App\Mail\SendForgotPassword( 'Sample Name', 'Link' );
    } );
} );

require __DIR__ . '/auth.php';
