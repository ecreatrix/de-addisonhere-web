<div class="profile section hidden">
    <h4 class="section-heading">Profile</h4>
    <div class="part flex">
        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="firstName" label="First Name" wire:model.defer="firstName" />
        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="lastName" label="Last Name" wire:model.defer="lastName" />
    </div>

    <div class="part flex">
        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="phone" label="Mobile" wire:model.defer="phone" />
        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="email" label="Email" wire:model.defer="email" />
    </div>

    <div class="part flex">
        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="address" label="Address" wire:model.defer="address" />
        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="city" label="City/Town" wire:model.defer="city" />
    </div>

    <div class="part flex">
        <select error_object="{{ $errors->__toString() }}" container_classes="col-6" id="province" label="Province" wire:model.defer="province" :options="[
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
        </select>
        <input type="text" error_object="{{ $errors->__toString() }}" container_classes="col-6 required" id="postalCode" label="Postal Code" wire:model.defer="postalCode" />
    </div>
</div>
