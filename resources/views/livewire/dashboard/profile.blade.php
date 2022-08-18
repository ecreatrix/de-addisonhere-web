<div id="admin-profile" class="collapse" data-bs-parent="#adminContent">
    <div class="layout-item">
        <h4>Profile</h4>

        <form wire:submit.prevent="profile" wire:loading.class="loading" enctype="multipart/form-data">
            @csrf
            <x-form-loading />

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
            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Save changes</button>
                <x-form-alert tag="h3" />
            </div>
        </form>
        <x-form-message tag="h6" />
    </div>

    <div class="layout-item">
        <h4>Password</h4>

        <form wire:submit.prevent="password" wire:loading.class="loading" enctype="multipart/form-data">
            <div class="mb-3 row"> 
                <div class="col-6">
                    <x-larastrap::password error_object="{{ $errors->__toString() }}" container_classes="input-group has-validation" id="password" label="Password" wire:model.defer="password"></x-larastrap::password>
                </div><div class="col-6">
                    <x-larastrap::password error_object="{{ $errors->__toString() }}" container_classes="input-group has-validation" id="confirmPassword" label="Confirm Password" wire:model.defer="confirmPassword"></x-larastrap::password>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Update password</button>
                <x-form-alert tag="h3" />
            </div>
        </form>
        <x-form-message tag="h6" />
    </div>
</div>