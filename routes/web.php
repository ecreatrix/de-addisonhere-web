<?php

//use App\Http\Livewire\Dashboard\UserManagement;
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

Route::middleware( 'web' )->group( function () {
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

    Route::get( 'dashboard', function () {
        if ( Auth::check() ) {
            return view( 'pages/dashboard' );
        } else {
            return view( 'auth/login' );
        }
    } )->name( 'dashboard' );

    Route::get( 'register', function () {
        return view( 'auth/register' );
    } )->name( 'register' );

    //Route::post( 'register', function () {
    //    return view( 'auth/register' );
    //} );

    Route::get( 'login', function () {
        return view( 'auth/login' );
    } )->name( 'login' );

    //Route::post( 'login', function () {
    //    return view( 'auth/login' );
    //} );

    Route::get( 'forgot-password', function () {
        return view( 'auth/forgot-password' );
    } )->name( 'password.request' );

    //Route::post( 'forgot-password', function () {
    //    return view( 'auth/forgot-password' );
    //} )->name( 'password.email' );

    Route::get( 'reset-password/{token}', function () {
        return view( 'auth/reset-password' );
    } )->name( 'password.reset' );

    //Route::post( 'reset-password', function () {
    //    return view( 'auth/reset-password' );
    //} )->name( 'password.update' );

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
    //    return view( 'auth.register' );
    //} )->name( 'register.render' );

    //Route::match( 'post', '/sign-up', [Login::class, 'store'] )->name( 'login.store' );
    //Route::match( 'post', '/custom-registration', [CustomAuthController::class, 'customRegistration'] )->name( 'register.custom' );
    //Route::match( 'get', '/signout', [CustomAuthController::class, 'signOut'] )->name( 'signout' );

} );

Route::middleware( 'auth' )->group( function () {
    //Route::get( 'profile', Dashboard::class )->name( 'profile' );
    //Route::get( 'settings', Dashboard::class )->name( 'settings' );
    //Route::get( 'messages', Dashboard::class )->name( 'messages' );
    //Route::get( 'user-management', UserManagement::class )->name( 'user-management' );

    Route::get( '/mailable', function () {
        return new App\Mail\SendForgotPassword( 'Forgot Password', 'Link' );
    } );
} );

require __DIR__ . '/auth.php';
