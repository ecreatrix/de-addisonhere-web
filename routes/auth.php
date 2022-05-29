<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware( 'guest' )->group( function () {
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
} );

Route::middleware( 'auth' )->group( function () {
    Route::get( 'verify-email', function () {
        return view( 'auth/verify-email' );
    } )->name( 'verification.notice' );

    Route::get( 'verify-email/{id}/{hash}', function () {
        return view( 'auth/verify-email' );
    } )->middleware( ['signed', 'throttle:6,1'] )->name( 'verification.verify' );

    //Route::post( 'email/verification-notification', function () {
    //    return view( 'auth/verify-email' );
    //} )->middleware( 'throttle:6,1' )->name( 'verification.send' );

    Route::get( 'confirm-password', function () {
        return view( 'auth/confirm-password' );
    } )->name( 'password.confirm' );

    //Route::post( 'confirm-password', function () {
    //    return view( 'auth/confirm-password' );
    //} );

    Route::get( 'logout', [AuthenticatedSessionController::class, 'destroy'] )->name( 'logout' );
} );
