@props([
    'wrapperClass' => 'w-full',
    'inputClass' => '',
    'labelClass' => '',
    'label' => false,
    'type' => 'text',
    'value' => false,
    'wireModel' => false,
    'wireModelDefer' => true,
    'errors' => (object)[],
    'placeholder' => false,
    'showPassword',
])

@php
    $id = Str::random(9);

    $inputClass = trim($inputClass . " rounded-md rounded-r-0 h-14 border-0 border-r-0 border-neutral-300 bg-white peer block min-h-[auto] px-3 py-[0.32rem] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none focus:border-transparent focus:ring-0 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0 w-[calc(100%-44px)]" );

    $labelClass = trim($labelClass . " pointer-events-none absolute left-3 top-0 mb-0 max-w-[90%] origin-[0_0] truncate leading-14 text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[.15rem] peer-focus:scale-[0.8] peer-focus:text-primary peer-data-[te-input-state-active]:-translate-y-[1.15rem] peer-data-[te-input-state-active]:scale-[0.8] motion-reduce:transition-none" );

@endphp
<div class="{{ $wrapperClass }}">
    <div class="relative w-full flex justify-between" data-te-input-wrapper-init>
        <input {{ $attributes }} id="{{ $id }}" class="{{ $inputClass }}"
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            @if($wireModel)
                @if($wireModelDefer)
                    wire:model.defer="{{ $wireModel }}"
                @else
                    wire:model="{{ $wireModel }}"
                @endif
            @endif
            @if($value) value="{{ $value }}" @endif
            type="@if( $showPassword == 1 ){{ 'text' }}@else{{ 'password' }}@endif" {{ $attributes }}
            autocomplete="off"
            data-te-input-state-active
        />

        @if($label && $label != 'false')<label for="{{ $id }}" class="{{ $labelClass }}">{{ $label }}</label>@endif

        <div class="border border-l-1 border-neutral-300 border-solid flex items-center px-3 w-[44px]">
            <svg class="svg-inline--fa fa-eye fa-w-18 h-4 @if( $showPassword == 1 ) hidden @else show @endif" wire:click="$toggle('showPassword')" id="togglePasswordShow" style="cursor: pointer;" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="eye" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" data-fa-i2svg=""><path fill="currentColor" d="M279.6 160.4C282.4 160.1 285.2 160 288 160C341 160 384 202.1 384 256C384 309 341 352 288 352C234.1 352 192 309 192 256C192 253.2 192.1 250.4 192.4 247.6C201.7 252.1 212.5 256 224 256C259.3 256 288 227.3 288 192C288 180.5 284.1 169.7 279.6 160.4zM480.6 112.6C527.4 156 558.7 207.1 573.5 243.7C576.8 251.6 576.8 260.4 573.5 268.3C558.7 304 527.4 355.1 480.6 399.4C433.5 443.2 368.8 480 288 480C207.2 480 142.5 443.2 95.42 399.4C48.62 355.1 17.34 304 2.461 268.3C-.8205 260.4-.8205 251.6 2.461 243.7C17.34 207.1 48.62 156 95.42 112.6C142.5 68.84 207.2 32 288 32C368.8 32 433.5 68.84 480.6 112.6V112.6zM288 112C208.5 112 144 176.5 144 256C144 335.5 208.5 400 288 400C367.5 400 432 335.5 432 256C432 176.5 367.5 112 288 112z"></path></svg><!-- <i class="fas fa-eye" style="cursor: pointer"></i> -->
            <svg class="svg-inline--fa fa-eye-slash fa-w-18 h-4 @if( $showPassword == 1 ) show @else hidden @endif" wire:click="$toggle('showPassword')" id="togglePasswordhidden" style="cursor: pointer;" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="eye-slash" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" data-fa-i2svg=""><path fill="currentColor" d="M150.7 92.77C195 58.27 251.8 32 320 32C400.8 32 465.5 68.84 512.6 112.6C559.4 156 590.7 207.1 605.5 243.7C608.8 251.6 608.8 260.4 605.5 268.3C592.1 300.6 565.2 346.1 525.6 386.7L630.8 469.1C641.2 477.3 643.1 492.4 634.9 502.8C626.7 513.2 611.6 515.1 601.2 506.9L9.196 42.89C-1.236 34.71-3.065 19.63 5.112 9.196C13.29-1.236 28.37-3.065 38.81 5.112L150.7 92.77zM223.1 149.5L313.4 220.3C317.6 211.8 320 202.2 320 191.1C320 180.5 316.1 169.7 311.6 160.4C314.4 160.1 317.2 159.1 320 159.1C373 159.1 416 202.1 416 255.1C416 269.7 413.1 282.7 407.1 294.5L446.6 324.7C457.7 304.3 464 280.9 464 255.1C464 176.5 399.5 111.1 320 111.1C282.7 111.1 248.6 126.2 223.1 149.5zM320 480C239.2 480 174.5 443.2 127.4 399.4C80.62 355.1 49.34 304 34.46 268.3C31.18 260.4 31.18 251.6 34.46 243.7C44 220.8 60.29 191.2 83.09 161.5L177.4 235.8C176.5 242.4 176 249.1 176 255.1C176 335.5 240.5 400 320 400C338.7 400 356.6 396.4 373 389.9L446.2 447.5C409.9 467.1 367.8 480 320 480H320z"/></svg><!-- <i class="fas fa-eye-slash" style="cursor: pointer"></i> -->
        </div>

        <div class="group flex absolute left-0 top-0 w-full max-w-full h-full text-left pointer-events-none" data-te-input-notch-ref="" data-te-input-state-active=""><div class="pointer-events-none border border-solid box-border bg-transparent transition-all duration-200 ease-linear motion-reduce:transition-none left-0 top-0 h-full w-2 border-r-0 rounded-l-[0.25rem] group-data-[te-input-focused]:border-r-0 group-data-[te-input-state-active]:border-r-0 border-neutral-300 dark:border-neutral-600 group-data-[te-input-focused]:shadow-[-1px_0_0_#3b71ca,_0_1px_0_0_#3b71ca,_0_-1px_0_0_#3b71ca] group-data-[te-input-focused]:border-primary" data-te-input-notch-leading-ref="" style="width: 9px;"></div><div class="pointer-events-none border border-solid box-border bg-transparent transition-all duration-200 ease-linear motion-reduce:transition-none grow-0 shrink-0 basis-auto w-auto max-w-[calc(100%-1rem)] h-full border-r-0 border-l-0 group-data-[te-input-focused]:border-x-0 group-data-[te-input-state-active]:border-x-0 group-data-[te-input-focused]:border-t group-data-[te-input-state-active]:border-t group-data-[te-input-focused]:border-solid group-data-[te-input-state-active]:border-solid group-data-[te-input-focused]:border-t-transparent group-data-[te-input-state-active]:border-t-transparent border-neutral-300 dark:border-neutral-600 group-data-[te-input-focused]:shadow-[0_1px_0_0_#3b71ca] group-data-[te-input-focused]:border-primary" data-te-input-notch-middle-ref="" style="width: 69.6px;"></div><div class="pointer-events-none border border-solid box-border bg-transparent transition-all duration-200 ease-linear motion-reduce:transition-none grow h-full border-l-0 rounded-r-[0.25rem] group-data-[te-input-focused]:border-l-0 group-data-[te-input-state-active]:border-l-0 border-neutral-300 dark:border-neutral-600 group-data-[te-input-focused]:shadow-[1px_0_0_#3b71ca,_0_-1px_0_0_#3b71ca,_0_1px_0_0_#3b71ca] group-data-[te-input-focused]:border-primary" data-te-input-notch-trailing-ref=""></div></div>
    </div>

    @if($errors && $errors->has($wireModel))
        <div class="invalid-feedback mb-5 mt-2 text-pink">
            {{ $errors->first($wireModel) }}
        </div>
    @endif
</div>
