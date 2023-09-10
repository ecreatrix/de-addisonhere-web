<div class="row justify-content-start">
    <h4>Sign up to get started</h4>

    <div class="col-12 col-md-8 mt-4">
        <form wire:submit.prevent="store" @if(session()->has('message')) class="d-none" @endif wire:loading.class="loading">
            @csrf
            <x-form.loading />

            <div class="mb-3 row">
                <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6" id="firstName" label="First Name" wire:model.defer="firstName" />
                <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6" id="lastName" label="Last Name" wire:model.defer="lastName" />
            </div>

            <div class="mb-3 row">
                <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6" id="phone" label="Mobile" wire:model.defer="phone" />
                <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6" id="email" label="Email" wire:model.defer="email" />
            </div>

            <div class="mb-3 row">
                <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6" id="address" label="Address" wire:model.defer="address" />
                <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6" id="city" label="City/Town" wire:model.defer="city" />
            </div>

            <div class="mb-3 row">
                <x-form.select-province />
                <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6" id="postalCode" label="Postal Code" wire:model.defer="postalCode" />
            </div>

            <div class="my-5">
                <div class="row has-validation @error('category') is-invalid @enderror">
                    <x-larastrap::radios container_classes="col-6" error_object="{{ $errors->__toString() }}" name="category" container_classes="col-12 col-md-6" id="category" wire:model.defer="category" :options="[
                        'tutee' => 'I need help with technology',
                        ]">
                    </x-larastrap::radios>
                    <x-larastrap::radios container_classes="col-6" error_object="{{ $errors->__toString() }}" name="category" container_classes="col-12 col-md-6" id="category" wire:model.defer="category" :options="[
                        'tutor' => 'I would like to be a tutor',
                        ]">
                    </x-larastrap::radios>
                </div>
                @error('category')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <div class="mt-5 mb-3 row">
                    <input type="text" error_object="{{ $errors->__toString() }}" id="username" label="Username" wire:model.defer="username" />
                </div>

                <div class="mb-3 row">
                    <div class="col-6">
                        <input type="password" error_object="{{ $errors->__toString() }}" container_classes="input-group has-validation" id="password" label="Password" wire:model.defer="password" />
                    </div><div class="col-6">
                        <input type="password" error_object="{{ $errors->__toString() }}" container_classes="input-group has-validation" id="confirmPassword" label="Confirm Password" wire:model.defer="confirmPassword" />
                    </div>
                </div>
            </div>

            <div class="mb-3 col-12">
                <div class="check" container_classes="col-12" id="terms" label="I agree to AddisonHere’s Terms and Conditions" wire:model.defer="terms"> />
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Create Account</button>
            </div>

            <x-form.alert tag="h3" />
        </form>
        <x-form.message tag="h6" />
    </div>
</div>
