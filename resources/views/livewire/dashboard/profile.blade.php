<div id="admin-profile" class="collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'profile') show @endif" wire:ignore.self>

    <div class="layout-item">
        <h4>Profile</h4>

        <form wire:submit.prevent="profile" wire:loading.class="loading" enctype="multipart/form-data">
            @csrf
            <x-form-loading />
            <div class="mb-3 row"> 
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="profile-firstName" label="First Name" wire:model.defer="firstName" value="{{ $firstName }}"></x-larastrap::text>
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6" id="profile-lastName" label="Last Name" wire:model.defer="lastName" value="{{ $lastName }}"></x-larastrap::text>
            </div>
            
            <div class="mb-3 row"> 
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="profile-phone" label="Mobile" wire:model.defer="phone" value="{{ $phone }}"></x-larastrap::text>
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="profile-email" label="Email" wire:model.defer="email" value="{{ $email }}"></x-larastrap::text>
            </div>

            <div class="mb-3 row"> 
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="profile-address" label="Address" wire:model.defer="address" value="{{ $address }}"></x-larastrap::text>
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="profile-city" label="City/Town" wire:model.defer="city" value="{{ $city }}"></x-larastrap::text>
            </div>
            
            <div class="mb-3 row"> 
                <x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="profile-province" label="Province" wire:model.defer="province" value="{{ $province }}" :options="[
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
                <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6 required" id="profile-postalCode" label="Postal Code" wire:model.defer="postalCode" value="{{ $postalCode }}"></x-larastrap::text>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Save changes</button>
                <x-form-alert tag="h3" />
            </div>
        </form>
        <x-form-alert tag="h6" alert="dashboard-alert-profile" />
        <x-form-message tag="h6" message="dashboard-message-profile" />
    </div>

    <div class="layout-item">
        <h4>Update Password</h4>

        <form wire:submit.prevent="password" wire:loading.class="loading" enctype="multipart/form-data">
            @csrf
            <x-form-loading />
            <div class="mb-3 row"> 
                <div class="col-4">
                    <x-larastrap::password error_object="{{ $errors->__toString() }}" container_classes="input-group has-validation required" id="password-currentPassword" label="Current Password" wire:model.defer="currentPassword"></x-larastrap::password>
                </div><div class="col-4">
                    <x-larastrap::password error_object="{{ $errors->__toString() }}" container_classes="input-group has-validation required" id="password-newPassword" label="New Password" wire:model.defer="newPassword"></x-larastrap::password>
                </div><div class="col-4">
                    <x-larastrap::password error_object="{{ $errors->__toString() }}" container_classes="input-group has-validation required" id="password-confirmPassword" label="Confirm New Password" wire:model.defer="confirmPassword"></x-larastrap::password>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Update password</button>
                <x-form-alert tag="h3" />
            </div>
        </form>
        <x-form-alert tag="h6" alert="dashboard-alert-password" />
        <x-form-message tag="h6" message="dashboard-message-password" />
    </div>
</div>