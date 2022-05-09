@extends('layouts.app')

@section('title', 'Tutor Home')

@section('content')
    <x-larastrap::jumbotron class="hero" image="images/woman-blue.jpg">
        <h1>Getting Paid By<br/>Helping Others.<br/>Flexible Hours, Too!</h1>
        <div class="btns">
            <a class="btn btn-outline-white" href="tutee">Let's Begin</a>
        </div>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron>
    	<div class="row">
	        <div class="col-4">
	        	<h2 class="text-tertiary">Frustrated with<br>new technology?</h2>

	        	<p>Email not working? Forgot your password? Need IT support but don’t want to burden your adult children? If this sounds like you, look no further. The technology tutors at AddisonHere are here to help.</p>

		        <div class="btns">
		            <a class="btn btn-outline-tertiary" href="tutee">Find your Tutor</a>
		        </div>
		    </div>
	        <div class="col-4 col-offset-3">
	        	<h2 class="text-tertiary">Frustrated with<br>new technology?</h2>

	        	<p>Email not working? Forgot your password? Need IT support but don’t want to burden your adult children? If this sounds like you, look no further. The technology tutors at AddisonHere are here to help.</p>

		        <div class="btns">
		            <a class="btn btn-outline-tertiary" href="tutee">Find your Tutor</a>
		        </div>
		    </div>
		</div>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron image="images/woman-raised-hand.jpg">
    </x-larastrap::jumbotron>

    <x-larastrap::media_text image="images/woman-raised-hand.jpg" size-container=true media-side="right">
        <h2 class="text-tertiary">Frustrated with<br>new technology?</h2>

        <p>Email not working? Forgot your password? Need IT support but don’t want to burden your adult children? If this sounds like you, look no further. The technology tutors at AddisonHere are here to help.</p>

        <div class="btns">
            <a class="btn btn-outline-tertiary" href="tutee">Find your Tutor</a>
        </div>
    </x-larastrap::media_text>
@stop