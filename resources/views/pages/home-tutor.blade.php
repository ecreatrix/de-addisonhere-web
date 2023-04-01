@extends('layouts.app')

@section('title', 'Tutor Home')

@section('content')
    <x-larastrap::jumbotron classes="bg-secondary py-0">
        <div class="row block">
            <div class="col-12 col-md-6 d-flex flex-column jumbotron-padding justify-content-center lg">
                <h1 class="text-white pb-4 title-case text-center text-md-start">Getting Paid By</br>Helping Others.</br>Flexible Hours, Too!</h1>
                <div class="btns mx-auto mx-md-0">
                    <a class="btn btn-outline-white" href="/register">Let's Begin</a>
                </div>
            </div>
            <div class="align-items-center col d-flex pt-4 pt-md-5 right-md">
                <img class="w-100" src="{{ URL::asset('images/woman-laptop-transparent.png', 'a picture') }}" alt="man with tablet" height="1000" width="1000" />
            </div>
        </div>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="text-row-block">
    	<div class="row block">
	        <div class="col-12">
	        	<h2 class="text-secondary">You don’t need a specialized technical degree, just a familiarity with devices like smartphones, tablets, and laptops.</h2>
		    </div>
	        <div class="col-12">
                <p>Introducing AddisonHere, the online platform that matches technology tutors (a.k.a. a millennial or Gen-Zer like yourself) with older adults to provide basic technology support. Best of all, you don’t need a specialized technical degree, just a familiarity with devices like smartphones, tablets, and laptops. Responsibilities of a tutor include: Assisting older adults with common technology issues (i.e., smartphone problems, configuring email/login information, printer set-up, navigating social media). Helping bridge the digital divide between older adults and technology.</p>

                <div class="btns">
                    <a class="btn btn-outline-secondary" href="/register">Let's Begin</a>
                </div>
		    </div>
		</div>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="image-block parallax" image="images/woman-raised-hand.jpg">
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="text-row-block">
        <div class="row block">
            <div class="col-12">
                <h2 class="text-secondary">You create your own hours with no minimum. And sessions with clients are primarily done remotely.</h2>
            </div>
            <div class="col-12">
                <p>Why be a tutor at AddisonHere? We offer a flexible schedule for our tutors, meaning you create your own hours with no minimum. Sessions with clients are primarily done remotely. You will discuss your client’s technology needs and build a plan to provide ongoing support. Do you have what it takes to be an AddisonHere tutor?</p>

                <div class="btns">
                    <a class="btn btn-outline-secondary" href="/register">Register Now</a>
                </div>
            </div>
        </div>
    </x-larastrap::jumbotron>
@stop