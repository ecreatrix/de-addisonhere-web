<div class="mt-5" @if(session()->has('message')) class="d-none" @endif>
    <h5 class="text-blue mb-4">
        No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
    </h5>

    <form wire:submit.prevent="store">
        @csrf

        <div class="mb-3"> 
            <x-larastrap::text classes="" id="email" label="Email" name="email" wire:model.defer="email"></x-larastrap::text>
        </div>

        <div class="">
            <button type="submit" class="btn btn-lg btn-secondary">Email Password Reset Link</button>
        </div>

        @if(session()->has('alert'))
            <h6 class="alert alert-blue mt-4">{!! session('alert') !!}</h6>
        @endif
    </form>
</div>

@if (session()->has('message'))
    <h6 class="alert alert-primary mt-4">{!! session('message') !!}</h6>
@endif