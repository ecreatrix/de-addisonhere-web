@props([
    'wrapperClass' => 'w-full',
    'provinces' => false,
    'options' => false,
    'label' => false,
    'id' => false,
    'value' => false,
    'errors' => (object)[],
])

@php
    $id_no = Str::random(9);

    if($provinces) {
        $id = 'province';
        $label='Select Province';

        $options = App\Helpers\Misc::provinces();

        $value = App\Helpers\Misc::provinceKey($value);
    }

        $id_no = $id.'_'.$id_no;
@endphp

@if( $options )
<div class="{{ $wrapperClass }} bg-white" wire:ignore>
    <select id="{{ $id_no }}" wire:model.defer="{{ $id }}" data-te-select-init data-te-select-size="lg">
        <option class="h-14" value="false">{{ $label }}</option>

        @foreach($options as $key=>$name)
            <option class="h-14" value="{{ $key }}" @if($key == $value) selected @endif>{{ $name }}</option>
        @endforeach
    </select>

    @if(false && $errors)
        <div class="invalid-feedback mt-2 text-pink">
            @if ( $errors->has($params['id']) )
                {{ $errors->first($params['id']) }}
            @elseif( $errors->has($params['actualname'] ) )
                {{ $errors->first($params['actualname']) }}
            @endif
        </div>
    @endif
</div>
@endif
