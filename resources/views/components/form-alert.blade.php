@props(['tag'])

@if(session()->has('alert'))
    <{{ $tag }} class="alert alert-blue mt-4">{!! session('alert') !!}</{{ $tag }}>
@endif