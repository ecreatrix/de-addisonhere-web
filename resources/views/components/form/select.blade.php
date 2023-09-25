@props([
    'wrapperClass' => 'w-full',
    'provinces' => false,
    'options' => false,
    'label' => false,
    'id' => false,
    'errors' => (object)[],
])

@php
    $id_no = Str::random(9);

    if($provinces) {
        $id = 'province';
        $label='Select Province';

        $options = [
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
        ];
    }

        $id_no = $id.'_'.$id_no;
@endphp

@if( $options )
<div class="{{ $wrapperClass }} bg-white">
    <select id="{{ $id_no }}" wire:model.defer="{{ $id }}" data-te-select-init data-te-select-size="lg">
        <option class="h-14" value="false">{{ $label }}</option>

        @foreach($options as $key=>$name)
            <option class="h-14" value="{{ $key }}">{{ $name }}</option>
        @endforeach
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
@endif
