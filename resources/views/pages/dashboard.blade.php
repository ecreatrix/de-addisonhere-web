@extends('layouts.app')

@section('Dashboard', 'Dashboard')
@section('dashboard', true)
@section('page-class', 'dashboard-page')

@section('content')
    <x-larastrap::jumbotron>
        @livewire('dashboard.overview')
    </x-larastrap::jumbotron>
@stop