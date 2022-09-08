@props([
    'info' => [],
])

@if( $info != null )
    <div class="{{ $info['classes'] }}">
        <div class="intro row">
            <div class="from row col-12 col-md-4">
                <div class="sender">{{ $info['sender']->full_name() }}</div> 
                <div class="date">{{ $info['message']->created_at->format( 'M d, Y' ) }} {{ $info['message']->created_at->format( 'g:i A' ) }}</div>
            </div>
            <div class="subject col-11 col-md-7">{{ $info['message']->subject }}</div>
            <div class="actions col" data-bs-toggle="collapse" href="#actions-{{ $info['message']->id }}" role="button" aria-expanded="false" aria-controls="actions-{{ $info['message']->id }}">
                <i class="fa-light fa-2x fa-ellipsis-vertical"></i>
                <div id="actions-{{ $info['message']->id }}" class="buttons collapse">
                    <span>Mark as Read</span>
                    <span>Archive</span>
                    <span>Delete</span>
                    <span>Report</span>
                </div>
            </div>
        </div>
        <div class="body">{{ $info['message']->body }}</div>
    </div>
@endif