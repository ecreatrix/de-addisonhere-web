@extends('layouts.app')

@section('title', 'Tutor Home')

@section('content')
    <x-larastrap::jumbotron classes="text-row-block" image="images/woman-blue.jpg">
        <h1 class="text-white pb-4">Getting Paid By<br/>Helping Others.<br/>Flexible Hours, Too!</h1>
        <div class="btns">
            <a class="btn btn-outline-white" href="/register">Let's Begin</a>
        </div>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="text-row-block">
    	<div class="row">
	        <div class="col-4">
	        	<h2 class="text-secondary">You don’t need a<br/>specialized technical<br/>degree, just a familiarity<br/>with devices like<br/>smartphones, tablets,<br/>and laptops.</h2>
		    </div>
	        <div class="col-4 offset-4">
	        	<p>Introducing AddisonHere, the online platform that matches technology tutors (a.k.a. a millennial or Gen-Zer like yourself) with older adults to provide basic technology support. Best of all, you don’t need a specialized technical degree, just a familiarity with devices like smartphones, tablets, and laptops. Responsibilities of a tutor include: Assisting older adults with common technology issues (i.e., smartphone problems, configuring email/login information, printer set-up, navigating social media). Helping bridge the digital divide between older adults and technology.</p>

		        <div class="btns">
		            <a class="btn btn-outline-secondary" href="/register">Let's Begin</a>
		        </div>
		    </div>
		</div>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="image-block" image="images/woman-raised-hand.jpg">
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="text-row-block">
        <div class="row">
            <div class="col-4">
                <h2 class="text-secondary">You create your own<br/>hours with no minimum.<br/>And sessions with<br/>clients are primarily<br/>done remotely.</h2>
            </div>
            <div class="col-4 offset-4">
                <p>Why be a tutor at AddisonHere? We offer a flexible schedule for our tutors, meaning you create your own hours with no minimum. Sessions with clients are primarily done remotely. You will discuss your client’s technology needs and build a plan to provide ongoing support. Do you have what it takes to be an AddisonHere tutor?</p>

                <div class="btns">
                    <a class="btn btn-outline-secondary" href="/register">Register Now</a>
                </div>
            </div>
        </div>
    </x-larastrap::jumbotron>
@stop