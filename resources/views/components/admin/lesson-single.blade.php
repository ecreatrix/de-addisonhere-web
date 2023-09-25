@props([
'slug',
'id',
'item' => [],
])

<div class="single flex {{ $slug }}">
    <div class="date col-5 col-md-3">{{ date( 'd/m/Y', strtotime( $item['timeslot'] ) ) }}</div>
    <div class="cost col-5 col-md-2">${{ $item['cost'] }}</div>
    <div class="cost col-2 col-md-3 btn approval
        @if( $item['approved'] ) decline btn-secondary" wire:click="statusRejectLesson({{ $id }})">
            <span>Decline</span>
        @else accept btn-primary" wire:click="statusAcceptLesson({{ $id }})">
            <span>Accept</span>
        @endif
    </div>
    <div class="d-none icon col-1"><i class="fa-solid fa-ellipsis-vertical"></i></div>
</div class="single">
