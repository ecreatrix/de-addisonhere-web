<div class="row justify-content-start">
    <h4>Sign up to get started</h4>

    <div class="col-12 col-md-8 mt-4">
        <form wire:submit.prevent="store" @if(session()->has('message')) class="d-none" @endif wire:loading.class="loading">
            @csrf
            <x-form-loading />
            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                <x-larastrap::radio error_object="{{ $errors->__toString() }}" id="tutor" label="Tutor" wire:model.defer="tutor"></x-larastrap::radio>
                <x-larastrap::radio error_object="{{ $errors->__toString() }}" id="tutee" label="Tutee" wire:model.defer="tutee"></x-larastrap::radio>


              <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked>
              <label class="btn btn-outline-primary" for="btnradio1">Radio 1</label>

              <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
              <label class="btn btn-outline-primary" for="btnradio2">Radio 2</label>

              <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
              <label class="btn btn-outline-primary" for="btnradio3">Radio 3</label>
            </div>

            <div class="mb-3 row"> 
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6" id="firstName" label="First Name" wire:model.defer="firstName"></x-larastrap::text>
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6" id="lastName" label="Last Name" wire:model.defer="lastName"></x-larastrap::text>
            </div>
            
            <div class="mb-3 row"> 
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6" id="phone" label="Mobile" wire:model.defer="phone"></x-larastrap::text>
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6" id="email" label="Email" wire:model.defer="email"></x-larastrap::text>
            </div>

            <div class="mb-3 row"> 
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6" id="address" label="Address" wire:model.defer="address"></x-larastrap::text>
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6" id="city" label="City/Town" wire:model.defer="city"></x-larastrap::text>
            </div>
            
            <div class="mb-3 row"> 
                <x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-6" id="province" label="Province" wire:model.defer="province" :options="[
                    'AB' => 'Alberta',
                    'BC' => 'British Columbia',
                    'MB' => 'Manitoba',
                    'NB' => 'New Brunswick',
                    'NL' => 'Newfoundland and Labrador',
                    'NS' => 'Nova Scotia',
                    'NT' => 'Northwest Territories',
                    'NU' => 'Nunavut',
                    'ON' => 'Ontario',
                    'PE' => 'Prince Edward Island',
                    'QC' => 'Quebec',
                    'SK' => 'Saskatchewan',
                    'YT' => 'Yukon',
                    ]">
                </x-larastrap::select>
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6" id="postalCode" label="Postal Code" wire:model.defer="postalCode"></x-larastrap::text>
            </div>

            <div class="my-5">
                <div class="mb-3 row"> 
                    <x-larastrap::text error_object="{{ $errors->__toString() }}" id="username" label="Username" wire:model.defer="username"></x-larastrap::text>
                </div>

                <div class="mb-3 row"> 
                    <div class="col-6">
                        <x-larastrap::password error_object="{{ $errors->__toString() }}" container_classes="input-group has-validation" id="password" label="Password" wire:model.defer="password"></x-larastrap::password>
                    </div><div class="col-6">
                        <x-larastrap::password error_object="{{ $errors->__toString() }}" container_classes="input-group has-validation" id="confirmPassword" label="Confirm Password" wire:model.defer="confirmPassword"></x-larastrap::password>
                    </div>
                </div>
            </div>

            <div class="mb-3 col-12"> 
                <x-larastrap::check container_classes="col-12" id="terms" label="I agree to AddisonHere’s Terms and Conditions" wire:model.defer="terms"></x-larastrap::check>
            </div>
        
            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Create Account</button>
            </div>

            <x-form-alert tag="h3" />
        </form>
        <x-form-message tag="h6" />
    </div>
</div>