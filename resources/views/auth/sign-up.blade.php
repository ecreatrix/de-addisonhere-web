@extends('layouts.app')

@section('title', 'Sign Up')
@section('page-class', 'bg-gray-100')

@section('content')
    <x-larastrap::jumbotron classes="entry-block">
        <h1>Creating Your<br/>New Account</h3>
    </x-larastrap::jumbotron>

	<x-larastrap::jumbotron classes="jumbotron form-block signup-form">
	    @livewire('register')
	</x-larastrap::jumbotron>
@stop