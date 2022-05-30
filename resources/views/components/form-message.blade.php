@props(['tag'])

@if (session()->has('message'))
    <{{ $tag }} class="alert alert-primary mt-4">{!! session('message') !!}</{{ $tag }}>
@endif