@extends('layouts.app')

@section('title', 'Tutee Home')

@section('content')
    <x-larastrap::jumbotron classes="bg-tertiary py-0">
        <div class="row block">
            <div class="col-12 col-md-6 d-flex flex-column jumbotron-padding justify-content-center lg">
                <h1 class="text-white pb-4 title-case text-center text-md-start">Need help with<br/>your smartphone<br/>or computer?</h1>
                <div class="btns mx-auto mx-md-0">
                    <a class="btn btn-outline-white" href="/register">Let's Begin</a>
                </div>
            </div>
            <div class="align-items-end col d-flex pt-4 pt-md-5 right-md">
                <img class="w-100" src="{{ URL::asset('images/man-tablet-transparent.png', 'a picture') }}" alt="man with tablet" height="1000" width="1000" />
            </div>
        </div>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="text-row-block">
    	<div class="row block">
	        <div class="col-12">
	        	<h2 class="text-tertiary">The technology tutors at AddisonHere are here to help with any problems you have on your device or laptop.</h2>
		    </div>
	        <div class="col-12">
                AddisonHere is an online personalized IT service that connects local technology experts with older adults struggling to navigate the digital world. Learning how to use computers, tablets and smartphones without guidance can be overwhelming, but with the help of our tutors you can say toodaloo to all your tech problems. Contact AddisonHere today and receive personalized technology assistance from one of our tutors over the phone or in-person. Your tutor will build a plan to guide you through your technology needs.

                <div class="btns">
                    <a class="btn btn-outline-tertiary" href="/contact">Contact us</a>
                </div>
		    </div>
		</div>
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="image-block parallax" image="images/couple-laptop-patio.jpg">
    </x-larastrap::jumbotron>

    <x-larastrap::jumbotron classes="text-row-block">
        <div class="row block">
            <div class="col-12">
                <h2 class="text-secondary">Get the expert technology help you need and make the most of your devices today.</h2>
            </div>
            <div class="col-12">
                Assisting older Canadians to improve their digital literacy skills and increase their user confidence is our goal. Our digital age society is constantly evolving, and it can be challenging to keep up with trends. Get the expert technology help you need and make the most of your devices today.

                <div class="btns">
                    <a class="btn btn-outline-secondary" href="/register">Let's begin</a>
                </div>
            </div>
        </div>
    </x-larastrap::jumbotron>
@stop