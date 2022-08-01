<div class="mt-5" @if(session()->has('message')) class="d-none" @endif>
    <h5 class="text-blue mb-4">
        No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
    </h5>

    <form wire:submit.prevent="store" wire:loading.class="loading">
        @csrf
        <x-form-loading />

        <div class="mb-3"> 
            <x-larastrap::text classes="" error_object="{{ $errors->__toString() }}" id="email" label="Email" name="email" wire:model.defer="email"></x-larastrap::text>
        </div>

        <div class="">
            <button type="submit" class="btn btn-lg btn-outline-secondary">Email Password Reset Link</button>
        </div>
        
        <x-form-alert tag="h6" />
    </form>

    @if (session()->has('message'))
        <h6 class="alert alert-primary mt-4">{!! session('message') !!}</h6>
    @endif
</div>