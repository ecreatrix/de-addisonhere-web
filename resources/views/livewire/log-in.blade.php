<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        @if (session()->has('message'))
            <div class="alert alert-primary">
                {{ session('message') }}
            </div>
        @endif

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

            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-secondary">Log In</button>
            </div>

            @if(session('alert'))
                <h3 class="alert alert-blue mt-4">{{ session('alert') }}</h3>
            @endif
        </form>
    </div>
</div>