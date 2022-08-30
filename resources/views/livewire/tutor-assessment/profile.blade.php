<div class="profile section">
    <h4 class="section-heading">Profile</h4>
    <div class="part row"> 
        <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="firstName" label="First Name" wire:model.defer="firstName"></x-larastrap::text>
        <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="lastName" label="Last Name" wire:model.defer="lastName"></x-larastrap::text>
    </div>
    
    <div class="part row"> 
        <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="phone" label="Mobile" wire:model.defer="phone"></x-larastrap::text>
        <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="email" label="Email" wire:model.defer="email"></x-larastrap::text>
    </div>

    <div class="part row"> 
        <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="address" label="Address" wire:model.defer="address"></x-larastrap::text>
        <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="city" label="City/Town" wire:model.defer="city"></x-larastrap::text>
    </div>
    
    <div class="part row"> 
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
        <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="postalCode" label="Postal Code" wire:model.defer="postalCode"></x-larastrap::text>
    </div>
</div>