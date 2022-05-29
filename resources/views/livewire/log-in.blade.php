<div class="row justify-content-center">
    <div class="col-12 col-md-8">

        <form wire:submit.prevent="store" @if(session()->has('message')) class="d-none" @endif>
            @csrf
            <div class="mb-3"> 
                <x-larastrap::text classes="" id="username" label="Username" wire:model.defer="username"></x-larastrap::text>
            </div>

            <div class="mb-3">
                <x-larastrap::password type="password" classes="" id="password" label="Password" wire:model.defer="password"></x-larastrap::password>
            </div>

            <div class="mb-3">
                <x-larastrap::check type="checkbox" classes="" id="remember" label="Remember Me" wire:model.defer="remember"></x-larastrap::check>
            </div>

            <div class="row align-items-center">
                @if (Route::has('password.request'))
                    <a class="col underline text-reset text-end" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
                <button type="submit" class="col-2 btn btn-lg btn-outline-secondary">Log In</button>
            </div>

            <x-form-alert tag="h3" />
        </form>
        <x-form-message tag="h6" />
    </div>
</div>