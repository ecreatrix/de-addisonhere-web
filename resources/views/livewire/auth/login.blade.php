<div class="container">
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="md:w-2/3 mx-auto">
        <div class="w-full">
            <form wire:submit.prevent="store" @if(session()->has('message')) class="d-none" @endif wire:loading.class="loading">
                @csrf
                <x-form.loading />

                <div class="relative mb-3" data-te-input-wrapper-init>
                    <input type="text" class="w-full rounded-md h-12 border-0 bg-white peer block min-h-[auto] px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none focus:border-transparent focus:ring-0 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0" id="loginUsername" placeholder="Username" wire:model.defer="username" />

                    <label for="loginUsername" class="pointer-events-none absolute left-3 top-0 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary peer-data-[te-input-state-active]:-translate-y-[0.9rem] peer-data-[te-input-state-active]:scale-[0.8] motion-reduce:transition-none">Username</label>
                </div>

                <div class="relative mb-3" data-te-input-wrapper-init>
                    <input type="password" error_object="{{ $errors->__toString() }}" class="w-full rounded-md h-12 border-0 bg-white peer block min-h-[auto] px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none focus:border-transparent focus:ring-0 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0" id="loginPassword" placeholder="Password" wire:model.defer="password" />

                    <label for="loginPassword" class="pointer-events-none absolute left-3 top-0 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary peer-data-[te-input-state-active]:-translate-y-[0.9rem] peer-data-[te-input-state-active]:scale-[0.8] motion-reduce:transition-none">Password</label>
                </div>

                <div class="mb-3 flex items-center">
                    <input type="checkbox" class="rounded-sm" id="remember" label="Remember Me" wire:model.defer="remember" />
                    <label for="remember" class="ml-3">Remember Me</label>
                </div>

                <div class="flex items-center justify-end">
                    @if (Route::has('password.request'))
                        <a class="underline text-reset text-end pe-4" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    <button type="submit" class="btn-outline-pink btn-lg mt-0">Log In</button>
                </div>

                <x-form.alert tag="h3" />
            </form>

            <x-form.message tag="h6" />
        </div>
    </div>
</div>
