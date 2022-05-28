@extends('layouts.app')

@section('title', 'Log In')

@section('content')
    <x-larastrap::jumbotron classes="entry-block">
        <h1>Login</h3>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="jumbotron form-block signup-form">
        @livewire('login')
    </x-larastrap::jumbotron>
@stop