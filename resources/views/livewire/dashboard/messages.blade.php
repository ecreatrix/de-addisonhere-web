<div id="admin-messages" class="collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'messages') show @endif">
    <div class="layout-item">
        <h4>Messages</h4>

        <div class="row">
            <div class="col-4 all-messages">
                @foreach($messages as $info)
                    <div id="button-{{ $info['message_id'] }}" class="{{ App\Http\Livewire\Dashboard\Messages::get_classes( $this->mounted, $info['parent_id'], $info['message_id'], 'button' ) }} collapsed" data-bs-toggle="collapse" data-bs-target="#detailed-{{ $info['message_id'] }}" aria-expanded="true" aria-controls="detailed-{{ $info['message_id']}}" wire:ignore Xwire:click="actions_reset( {{ $info['parent_id'] ? $info['parent_id'] : 0 }},{{  $info['message_id']  }})">
                        <div class="row intro">
                            <div class="sender col">{{ $info['sender_name'] }}</div> 
                            <div class="date col">{{ $info['date'] }}</div>
                        </div>
                        <div class="subject">{{ \Illuminate\Support\Str::limit( $info['message']['subject'], 40 ) }}</div> 
                        <div class="body">{{ \Illuminate\Support\Str::limit( $info['message']['body'], 30 ) }}</div> 
                    </div>
                @endforeach
            </div>
            <div class="col detailed">
                @foreach($messages as $info)
                    <div class="{{ App\Http\Livewire\Dashboard\Messages::get_classes( $this->mounted, $info['parent_id'], $info['message_id'], 'collapsable' ) }}"><div id="detailed-{{ $info['message_id'] }}" class="collapse" data-bs-parent="#admin-messages" wire:ignore>
                        <x-admin.message top_id="{{ $info['message_id'] }}" :info="$info"/>

                        @if(array_key_exists('children', $info))
                            <div class="children">@foreach($info['children'] as $child)
                                <x-admin.message top_id="{{ $info['message_id'] }}" :info="$child"/>
                            @endforeach</div>
                        @endif
                    </div></div>
                @endforeach
            </div>
        </div>
    </div>
</div>