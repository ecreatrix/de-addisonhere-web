<?php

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

    Route::match( 'get', '/sign-up', function () {
        return view( 'pages/sign-up' );
    } );
    Route::match( 'get', '/log-in', function () {
        return view( 'pages/log-in' );
    } );

    Route::match( 'get', '/assessments', function () {
        return view( 'pages/money-tutor' );
    } );
    Route::match( 'get', '/fees', function () {
        return view( 'pages/money-tutee' );
    } );

    Route::match( 'get', '/dashboard-admin', function () {
        return view( 'pages/dashboard-admin' );
    } );
    Route::match( 'get', '/dashboard-tutor', function () {
        return view( 'pages/dashboard-tutor' );
    } );
    Route::match( 'get', '/dashboard-tutee', function () {
        return view( 'pages/dashboard-tutee' );
    } );
} );
