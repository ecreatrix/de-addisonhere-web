@props([
    'info' => [],
    'top_id' => false,
])

@if( $info != null )
    <div class="{{ App\Http\Livewire\Dashboard\Messages::get_classes( false, $info['parent_id'], $info['message_id'] ) }}">
        <div class="intro row">
            <div class="from row col-12 col-md-4">
                <div class="sender">{{ $info['sender_name'] }}</div> 
                <div class="date">{{ $info['date_time'] }}</div>
            </div>
            <div class="subject col-11 col-md-7">{{ $info['message']['subject'] }}</div>
            <div class="actions col dropdown">
                <div class="Xdropdown-toggle" href="#actions-{{ $info['message_id'] }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-light fa-2x fa-ellipsis-vertical"></i>
                </div>
                <ul id="actions-{{ $info['message_id'] }}" class="dropdown-menu">
                    @if( $info['meta']['last_read_at'] === null) <li class="action" wire:click="actions_read({{ $top_id }}, {{ $info['message_id'] }}, true)">Mark as Read</li>

                    @else <li class="action" wire:click="actions_read({{ $top_id }}, {{ $info['message_id'] }}, false)">Mark as Unread</li> @endif

                    @if( in_array( 'archive', $info['tags'] )) <li class="action" wire:click="actions_tags({{ $top_id }}, {{ $info['message_id'] }}, 'unarchive')">Unarchive</li>

                    @else <li class="action" wire:click="actions_tags({{ $top_id }}, {{ $info['message_id'] }}, 'archive')">Archive</li> @endif

                    <li class="action" wire:click="actions_delete({{ $top_id }}, {{ $info['message_id'] }})">Delete</li>

                    @if( in_array( 'report', $info['tags'] )) <li class="action" wire:click="actions_tags({{ $top_id }}, {{ $info['message_id'] }}, 'unreport')">Unreport</li>

                    @else <li class="action" wire:click="actions_tags({{ $top_id }}, {{ $info['message_id'] }}, 'report')">Report</li> @endif
                </ul>
            </div>
        </div>
        <div class="body">{{ $info['message']['body'] }}</div>

        @if( in_array( 'report', $info['tags'] )) <div class="text-bg-warning message">This message has been reported</div> @endif
    </div>
@endif