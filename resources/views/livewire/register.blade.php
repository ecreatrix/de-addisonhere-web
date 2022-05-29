<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <h4>Sign up to get started</h4>

        <form wire:submit.prevent="store" @if(session()->has('message')) class="d-none" @endif>
            @csrf
            <div class="row">
        <div class="mb-3 row"> 
            <x-larastrap::text container_classes="col-6" id="firstName" label="First Name" wire:model.defer="firstName"></x-larastrap::text>
            <x-larastrap::text container_classes="col-6" id="lastName" label="Last Name" wire:model.defer="lastName"></x-larastrap::text>
        </div>
        
        <div class="mb-3 row"> 
            <x-larastrap::text container_classes="col-6" id="phone" label="Mobile" wire:model.defer="phone"></x-larastrap::text>
            <x-larastrap::text container_classes="col-6" id="email" label="Email" wire:model.defer="email"></x-larastrap::text>
        </div>

        <div class="mb-3 row"> 
            <x-larastrap::text container_classes="col-6" id="address" label="Address" wire:model.defer="address"></x-larastrap::text>
            <x-larastrap::text container_classes="col-6" id="city" label="City/Town" wire:model.defer="city"></x-larastrap::text>
        </div>
        
        <div class="mb-3 row"> 
            <x-larastrap::text container_classes="col-6" id="province" label="Province" wire:model.defer="province"></x-larastrap::text>
            <x-larastrap::text container_classes="col-6" id="postalCode" label="Postal Code" wire:model.defer="postalCode"></x-larastrap::text>
        </div>
        
                <div class="col col-6 form-floating mb-3 @error('firstName') error @endif">
                    <x-larastrap::field classes="" id="firstName" label="First Name" wire:model.defer="firstName">
                        
                    </x-larastrap::field>
                </div>
                <div class="col col-6 form-floating mb-3 @error('lastName') error @endif">
                    <input type="text" placeholder="Name" id="lastName" class="form-control" wire:model.defer="lastName" autofocus>
                    <label for="last-name">Last Name</label>
                    @error('lastName')
                        <span class="alert alert-secondary">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row d-none">
                <div class="col col-md-6 form-floating mb-3">
                    <input type="text" placeholder="(000) 000-0000" id="phone" class="form-control" wire:model.defer="phone" autofocus>
                    <label for="phone">Phone Number</label>
                    @error('phone')
                        <span class="alert alert-secondary">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col col-md-6 form-floating mb-3">
                    <input type="text" placeholder="name@example.com" id="email" class="form-control" wire:model.lazy="email" autofocus>
                    <label for="email">Email address</label>
                    @error('email')
                        <span class="alert alert-secondary">{{ $message }}
                            @if($message === 'This email is in use.')
                                Did you mean to <a class="btn-link" href="/log-in">log in</a> instead?
                            @endif
                        </span>
                    @enderror
                </div>
            </div>
            <div class="row d-none">
                <div class="col col-md-12 form-floating mb-3">
                    <input type="text" placeholder="User Name" id="username" class="form-control" wire:model="username" autofocus>
                    <label for="username">Username</label>
                    @error('username')
                        <span class="alert alert-secondary">{{ $message }}
                            @if($message === 'This username is in use.')
                                Did you mean to <a class="btn-link" href="/log-in">log in</a> instead?
                            @endif
                        </span>
                    @enderror
                </div>
            </div>
            <div class="row d-none">
                <div class="col col-md-6 form-floating mb-3">
                    <input type="password" placeholder="Password" id="password" class="form-control" wire:model="password">
                    <label for="password">Password</label>
                    @error('password')
                        <span class="alert alert-secondary">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col col-md-6 form-floating mb-3">
                    <input type="password" placeholder="Confirm Password" id="confirm-password" class="form-control" wire:model="confirmPassword">
                    <label for="confirm-password">Confirm Password</label>
                    @error('confirmPassword')
                        <span class="alert alert-secondary">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="address my-4 d-none">
                <h4 class="">Address</h4>
                <div class="row">
                    <div class="col col-md-6 form-floating mb-3">
                        <input type="text" placeholder="Address" id="address" class="form-control" wire:model.defer="address" autofocus>
                        <label for="address">Street Address</label>
                        @error('address')
                            <span class="alert alert-secondary">{{ $message }}</span>
                        @endif
                    </div>
                    <div class="col col-md-6 form-floating mb-3">
                        <input type="text" placeholder="City/Town" id="city" class="form-control" wire:model.defer="city" autofocus>
                        <label for="city">City/Town</label>
                        @error('city')
                            <span class="alert alert-secondary">{{ $message }}</span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col col-md-6 form-floating mb-3">
                        <select wire:model.defer="province" id="province" class="form-select" aria-label="Province">
                            <option selected>Select</option>
                            <option value="AB">Alberta</option>
                            <option value="BC">British Columbia</option>
                            <option value="MB">Manitoba</option>
                            <option value="NB">New Brunswick</option>
                            <option value="NL">Newfoundland and Labrador</option>
                            <option value="NS">Nova Scotia</option>
                            <option value="NT">Northwest Territories</option>
                            <option value="NU">Nunavut</option>
                            <option value="ON">Ontario</option>
                            <option value="PE">Prince Edward Island</option>
                            <option value="QC">Quebec</option>
                            <option value="SK">Saskatchewan</option>
                            <option value="YT">Yukon</option>
                        </select>
                        <label for="province">Province</label>
                        @error('province')
                            <span class="alert alert-secondary">{{ $message }}</span>
                        @endif
                    </div>
                    <div class="col col-md-6 form-floating mb-3">
                        <input type="text" placeholder="X0X 0X0" id="postalCode" class="form-control" wire:model.defer="postalCode" autofocus>
                        <label for="postalCode">Postal Code</label>
                        @error('postalCode')
                            <span class="alert alert-secondary">{{ $message }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Create Account</button>
            </div>

            @if (session()->has('message'))
                <h6 class="alert alert-primary mt-4">{!! session('message') !!}</h6>
            @endif
            @if(session('alert'))
                <h3 class="alert alert-blue mt-4">{!! session('alert') !!}</h3>
            @endif
        </form>
    </div>
</div>