@if (filled($brand = filament()->getBrandName()))
    <div
        {{
            $attributes->class([
                'fi-logo text-xl font-bold leading-5 tracking-tight text-gray-950 dark:text-white',
            ])
        }}
    >
        <x-logos.logo-horizontal-green-black class="block h-9 w-auto fill-current h-full w-full" />
    </div>
@endif
