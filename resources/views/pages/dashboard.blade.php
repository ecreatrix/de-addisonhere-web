@extends('layouts.app')

@section('Dashboard', 'Dashboard')
@section('dashboard', true)
@section('page-class', 'bg-gray-5002')

@section('content')
    <x-larastrap::jumbotron classes="dashboard">
        @livewire('dashboard')
    </x-larastrap::jumbotron>
@stop