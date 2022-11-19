@props([
'slug',
'item' => [],
])

<div class="single row status-{{ $slug }}">
    <div class="date col-5 col-md-3">{{ date( 'd/m/Y', strtotime( $item['timeslot'] ) ) }}</div>
    <div class="cost col-5 col-md-2">${{ $item['cost'] }}</div>
    <div class="cost col-2 col-md-3 btn
        @if( $item['approved'] ) 
        btn-secondary">
            <span wire:click="statusRejectLesson()">Decline</span> 
        @else 
        btn-primary">
            <span wire:click="statusAcceptLesson()">Accept</span>
        @endif
    </div>
    <div class="d-none icon col-1"><i class="fa-solid fa-ellipsis-vertical"></i></div>
</div class="single">