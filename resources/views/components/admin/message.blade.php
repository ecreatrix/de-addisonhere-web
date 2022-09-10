@props([
    'info' => [],
    'top_id' => false,
])

@if( $info != null )
    <div class="{{ App\Http\Livewire\Dashboard\Messages::get_classes( $info['message_id'] ) }}">
        <div class="intro row">
            <div class="from row col-12 col-md-4">
                <div class="sender">{{ $info['sender_name'] }}</div> 
                <div class="date">{{ $info['date_time'] }}</div>
            </div>
            <div class="subject col-11 col-md-7">{{ $info['message']['subject'] }}</div>
            <div class="actions col" wire:click="actions_activate({{ $top_id }}, {{ $info['message_id'] }})">
                <i class="fa-light fa-2x fa-ellipsis-vertical" href="#actions-{{ $info['message_id'] }}" data-bs-toggle="dropdown" aria-expanded="false"></i>
                <ul id="actions-{{ $info['message_id'] }}" class="dropdown-menu @if($this->active_message === $info['message_id']) show @endif">
                    @if( $info['meta']['last_read_at'] === null) <li class="action" wire:click="actions_read({{ $top_id }}, {{ $info['message_id'] }})">Mark as Read</li>
                    @else<li class="action" wire:click="actions_unread({{ $top_id }}, {{ $info['message_id'] }})">Mark as Unread</li>@endif
                    <li class="action" wire:click="actions_archive({{ $top_id }}, {{ $info['message_id'] }})">Archive</li>
                    <li class="action" wire:click="actions_delete({{ $top_id }}, {{ $info['message_id'] }})">Delete</li>
                    <li class="action" wire:click="actions_report({{ $top_id }}, {{ $info['message_id'] }})">Report</li>
                </ul>
            </div>
        </div>
        <div class="body">{{ $info['message']['body'] }}</div>
    </div>
@endif