@props([
    'info' => [],
    'top_id' => false,
])

@if( $info != null )
    <div class="{{ App\Http\Livewire\Dashboard\Messages::get_classes( $top_id, $info['message_id'] ) }}" wire:loading.class="updating">
        <div class="message-processing"><div class="spinner-grow" role="status">
          <span class="visually-hidden">Loading...</span>
        </div></div>

        <div class="block">
            <div class="intro">
                <div class="from row col-12 col-md-4 @if( in_array( 'archived', $info['tags'] ) ) collapsed @endif" data-bs-toggle="collapse" data-bs-target="#body-{{ $info['message_id'] }}" aria-expanded="true" aria-controls="body-{{ $info['message_id'] }}" wire:ignore.self>
                    <div class="sender-name">From: {{ $info['sender_name'] }}</div> 
                    <div class="recipients">To: {{ $info['recipients_names'] }}</div> 
                    <div class="date">{{ $info['date_time'] }}</div>
                </div>

                <div class="subject col-11 col-md-7 @if( in_array( 'archived', $info['tags'] ) ) collapsed @endif" data-bs-toggle="collapse" data-bs-target="#body-{{ $info['message_id'] }}" aria-expanded="true" aria-controls="body-{{ $info['message_id']}}" wire:ignore.self>{{ $info['message']['subject'] }}</div>

                <div class="actions col dropdown">
                    <div class="options">
                        <div class="col" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-custom-class="custom-tooltip" data-bs-title="Reply to this message">
                            <i class="fa-light fa-2x fa-flip-vertical fa-arrow-turn-down-left" data-bs-toggle="collapse" data-bs-target="#compose-message-reply" aria-expanded="true" aria-controls="compose-message-reply" wire:click="actions_set_parent( {{ $top_id }} )"></i>
                        </div>

                        <div class="col Xdropdown-toggle" href="#actions-{{ $info['message_id'] }}" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-light fa-2x fa-ellipsis-vertical"></i>
                        </div>

                        <ul id="actions-{{ $info['message_id'] }}" class="dropdown-menu" wire:ignore.self>
                            @if( $info['meta']['last_read_at'] === null) <li class="action" wire:click="actions_read({{ $top_id }}, {{ $info['message_id'] }}, true)">Mark as Read</li>

                            @else <li class="action" wire:click="actions_read({{ $top_id }}, {{ $info['message_id'] }}, false)">Mark as Unread</li> @endif

                            @if( in_array( 'archived', $info['tags'] ) ) <li class="action" wire:click="actions_tags({{ $top_id }}, {{ $info['message_id'] }}, 'unarchive')">Unarchive</li>

                            @else <li class="action" wire:click="actions_tags({{ $top_id }}, {{ $info['message_id'] }}, 'archived')">Archive</li> @endif

                            @if( in_array( 'reported', $info['tags'] )) <li class="action" wire:click="actions_tags({{ $top_id }}, {{ $info['message_id'] }}, 'unreport')">Cancel Report</li>

                            @else <li class="action" wire:click="actions_tags({{ $top_id }}, {{ $info['message_id'] }}, 'reported')">Report</li> @endif

                            @if( $info['deleted'] ) <li class="action" wire:click="actions_delete({{ $info['message_id'] }} )">Cancel Deletion</li>

                            @else <li class="action" wire:click="actions_delete({{ $info['message_id'] }} )">Delete</li> @endif
                        </ul>
                    </div>
                </div>
            </div>

            <div id="body-{{ $info['message_id'] }}" class="body-wrapper collapse @if( !in_array( 'archived', $info['tags'] ) ) show @endif" wire:ignore.self><div class="body">{{ $info['message']['body'] }}</div></div>
        </div>

        @if( in_array( 'reported', $info['tags'] )) <div class="text-bg-warning message">You have reported this message</div> @endif
        @if( $info['deleted'] ) <div class="text-bg-black message">This message is schedule to to be deleted on {{ $info['deleted'] }}</div> @endif
    </div>
@endif