@extends('layouts.app')

@section('Dashboard', 'Dashboard')
@section('admin', true)
@section('page-class', 'dashboard-page')

@section('content')
    @livewire('dashboard.overview')
@stop