<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <form wire:submit.prevent="store" @if(session()->has('message')) class="d-none" @endif wire:loading.class="loading">
            @csrf
            <x-form-loading />

            <div class="mb-3"> 
                <x-larastrap::text classes="" error_object="{{ $errors->__toString() }}" id="username" label="Username" wire:model.defer="username"></x-larastrap::text>
            </div>

            <div class="mb-3">
                <x-larastrap::password type="password" classes="" error_object="{{ $errors->__toString() }}" id="password" label="Password" wire:model.defer="password"></x-larastrap::password>
            </div>

            <div class="mb-3">
                <x-larastrap::check type="checkbox" classes="" id="remember" label="Remember Me" wire:model.defer="remember"></x-larastrap::check>
            </div>

            <div class="d-flex align-items-center justify-content-end">
                @if (Route::has('password.request'))
                    <a class="underline text-reset text-end pe-4" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
                <button type="submit" class="btn btn-lg btn-outline-secondary">Log In</button>
            </div>
            <x-form-alert tag="h3" />
        </form>
        <x-form-message tag="h6" />
    </div>
</div>