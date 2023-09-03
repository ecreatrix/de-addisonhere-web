@props(['active','list' => true])

@php
$default = 'uppercase p-0 transition duration-200 hover:text-green hover:ease-in-out focus:text-neutral-700 disabled:text-neutral-600/30 motion-reduce:transition-none lg:px-2 [&.active]:text-black/90';
$classes = ($active ?? false)
    ? $default. ' text-pink '
    : $default. ' text-black ';
clock($classes);
$list = filter_var($list, FILTER_VALIDATE_BOOLEAN);
@endphp



@if ($list)
    <li class="mb-4 pl-2 lg:mb-0 lg:pl-0 lg:pr-1" data-te-nav-item-ref>
@endif
    <a {{ $attributes->merge(['class' => $classes]) }} data-te-nav-link-ref>
        {{ $slot }}
    </a>
@if ($list)
    </li>
@endif
