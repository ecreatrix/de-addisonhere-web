@extends('layouts.app')

@section('title', 'Reset Password')
@section('entry-block', 'Reset Password')
@section('page-class', 'bg-gray-100')

@section('content')
    <x-larastrap::jumbotron classes="form-block login-form">
        <x-auth-session-status class="mb-4" :status="session('status')" />
        @livewire('auth.reset-password')
    </x-larastrap::jumbotron>
@stop
