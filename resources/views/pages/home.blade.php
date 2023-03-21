@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <x-larastrap::media_text classes="circle-media" image="images/woman-on-phone.jpg" size-container=true media-side="right">
        <h1>Let’s Work<br>Together</h1>
        <div class="btns btn-group">
            <a class="btn btn-outline-secondary" href="tutor">Become a Tutor</a>
            <a class="btn btn-outline-tertiary" href="tutee">Find your Tutor</a>
        </div>
    </x-larastrap::media_text>

    <div class="bg-gray-100">
        <x-larastrap::media_text classes="circle-media" image="images/woman-on-couch.jpg" size-container=true>
            <h2 class="text-secondary">Earn Money By Helping Older Adults With Their Technology Problems.</h2>

            <p>Tired of helping your grandma fix her Skype camera? Dad forgot his email password again? These issues are easy to solve but tedious to complete. If only there was a way to get paid for doing it…oh, wait, there is!</p>

            <div class="btns">
                <a class="btn btn-outline-secondary" href="tutor">Become a Tutor</a>
            </div>
        </x-larastrap::media_text>
    </div>

    <x-larastrap::media_text classes="circle-media" image="images/woman-need-tech-help.jpg" size-container=true media-side="right">
        <h2 class="text-tertiary">Frustrated with<br>new technology?</h2>

        <p>Email not working? Forgot your password? Need IT support but don’t want to burden your adult children? If this sounds like you, look no further. The technology tutors at AddisonHere are here to help.</p>

        <div class="btns">
            <a class="btn btn-outline-tertiary" href="tutee">Find your Tutor</a>
        </div>
    </x-larastrap::media_text>
@stop