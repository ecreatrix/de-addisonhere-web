@props([
    'wrapperClass' => 'w-full',
    'errors' => (object)[],
])

@php
    $id = Str::random(9);
@endphp

<div class="{{ $wrapperClass }} bg-white">
    <select id="province_{{ $id }}" label="Province" wire:model.defer="province" data-te-select-init data-te-select-size="lg">
    <option class="h-14" value="AB">Alberta</option>
    <option class="h-14" value="BC">British Columbia</option>
    <option class="h-14" value="MB">Manitoba</option>
    <option class="h-14" value="NB">New Brunswick</option>
    <option class="h-14" value="NL">Newfoundland and Labrador</option>
    <option class="h-14" value="NS">Nova Scotia</option>
    <option class="h-14" value="NT">Northwest Territories</option>
    <option class="h-14" value="NU">Nunavut</option>
    <option class="h-14" value="ON">Ontario</option>
    <option class="h-14" value="PE">Prince Edward Island</option>
    <option class="h-14" value="QC">Quebec</option>
    <option class="h-14" value="SK">Saskatchewan</option>
    <option class="h-14" value="YT">Yukon</option>
</select>

    @if(false && $errors)
        <div class="invalid-feedback mb-4">
            @if ( $errors->has($params['id']) )
                {{ $errors->first($params['id']) }}
            @elseif( $errors->has($params['actualname'] ) )
                {{ $errors->first($params['actualname']) }}
            @endif
        </div>
    @endif
</div>
