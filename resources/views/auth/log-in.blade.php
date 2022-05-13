@extends('layouts.app')

@section('title', 'Log In')

@section('content')
    <x-larastrap::jumbotron classes="bg-blue entry-block">
        <h1>Login</h3>
    </x-larastrap::jumbotron>

	<x-larastrap::jumbotron classes="jumbotron form-block login-form">
    	<div class="container">
	        <div class="row justify-content-center">
	            <div class="col-12 col-md-8">
                    <form method="POST" action="{{ route('login.custom') }}">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="text" placeholder="Email" id="email" class="form-control" name="email" required
                                autofocus>
                            @if ($errors->has('email'))
                            	<span class="text-danger">{{ $errors->first('email') }}</span>
                            @endif
                            <label for="username">username</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="password" placeholder="Password" id="password" class="form-control" name="password" required>
                            @if ($errors->has('password'))
                            	<span class="text-danger">{{ $errors->first('password') }}</span>
                            @endif
                            <label for="password">Password</label>
                        </div>

                        <div class="form-floating mb-3">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="remember"> Remember Me
                                </label>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-secondary btn-lg">Log In</button>
                        </div>
                    </form>
	 	        </div>
	        </div>
	    </div>
    </x-larastrap::jumbotron>
@stop