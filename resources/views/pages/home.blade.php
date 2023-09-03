@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="bg-white"><div class="container circle-media has-media-on-the-right"><div class="flex">
    <div class="w-1/2 flex justify-center self-center"><div class="pr-48">
        <h1>Let’s Work<br>Together</h1>
        <div class="btns btn-group">
            <a class="btn-outline-pink" href="{{route('tutor')}}">Become a Tutor</a>
            <a class="btn-outline-blue" href="{{route('tutee')}}">Find your Tutor</a>
        </div>
    </div></div>
    <div class="w-1/2 pb-1/2 h-0 rounded-full bg-cover bg-no-repeat bg-center" style="background-image:url({{Vite::asset('resources/images/content/woman-on-phone.jpg')}});">
    </div>
</div></div></div>

<div class="bg-gray-100"><div class="container circle-media has-media-on-the-right"><div class="flex">
    <div class="w-1/2 pb-1/2 h-0 rounded-full bg-cover bg-no-repeat bg-center" style="background-image:url({{Vite::asset('resources/images/content/woman-on-couch.jpg')}});background-position:50% 50%">
    </div>
    <div class="w-1/2 flex justify-center self-center"><div class="pl-48">
        <h2 class="text-pink">Earn Money By Helping Older Adults With Their Technology Problems.</h2>

            <p>Tired of helping your grandma fix her Skype camera? Dad forgot his email password again? These issues are easy to solve but tedious to complete. If only there was a way to get paid for doing it…oh, wait, there is!</p>

            <div class="btns">
                <a class="btn-outline-pink" href="{{route('tutor')}}">Become a Tutor</a>
            </div>
    </div></div>
</div></div></div>

<div class="bg-white"><div class="container circle-media has-media-on-the-right"><div class="flex">
    <div class="w-1/2 flex justify-center self-center"><div class="pr-48">
        <h2 class="text-blue">Frustrated with<br>new technology?</h2>

        <p>Email not working? Forgot your password? Need IT support but don’t want to burden your adult children? If this sounds like you, look no further. The technology tutors at AddisonHere are here to help.</p>

        <div class="btns">
            <a class="btn-outline-blue" href="{{route('tutor')}}">Find your Tutor</a>
        </div>
    </div></div>
    <div class="w-1/2 pb-1/2 h-0 rounded-full bg-cover bg-no-repeat bg-center" style="background-image:url({{Vite::asset('resources/images/content/woman-need-tech-help.jpg')}});background-position:50% 50%">

    </div>
</div></div></div>
@stop
