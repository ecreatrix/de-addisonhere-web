<div id="admin-messages" class="bg-white p-4 rounded-md hidden opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block" @if(App\Livewire\Dashboard\Sidebar::checkActiveSection('messages')) data-te-tab-active @endif role="tabpanel" aria-labelledby="admin-messages-tab">
    <div class="layout-item">
        <div class="mb-4 heading">
            <h4 class="pb-4">Messages</h4>
            <div class="ms-4 compose-button compose-message-button collapsed" data-bs-toggle="collapse" data-bs-target="#compose-message" aria-expanded="true" aria-controls="compose-message" wire:click="actions_set_parent( null )"><i class="fa-solid fa-pencil"></i></div>
        </div>

        <div class="flex">
            <div class="col-4 all-messages">
                @foreach($all_messages as $info)
                    <div id="button-{{ $info['parent']['message_id'] }}" class="button collapsed" data-bs-toggle="collapse" data-bs-target="#detailed-{{ $info['parent']['message_id'] }}" aria-expanded="true" aria-controls="detailed-{{ $info['parent']['message_id']}}" wire:ignore.self><div class="{{ App\Livewire\Dashboard\Messages::get_classes( $info['parent']['parent_id'], $info['parent']['message_id'], true ) }}" wire:click="actions_read({{$info['parent']['message_id'] }}, {{ $info['parent']['message_id'] }}, true)">
                        <div class="flex intro">
                            <div class="sender-name col">{{ $info['parent']['sender_name'] }}</div>
                            <div class="date col">{{ $info['parent']['date'] }}</div>
                        </div>
                        <div class="subject">{{ \Illuminate\Support\Str::limit( $info['parent']['message']['subject'], 40 ) }}</div>
                        <div class="body">{{ \Illuminate\Support\Str::limit( $info['parent']['message']['body'], 30 ) }}</div>
                    </div></div>
                @endforeach
            </div>
            <div class="col detailed">
                @foreach($all_messages as $info)
                    <div id="detailed-{{ $info['parent']['message_id'] }}" class="collapse wrapper" data-bs-parent="#admin-messages" wire:ignore.self>
                        <x-admin.message-single top_id="{{ $info['parent']['message_id'] }}" :info="$info['parent']"/>

                        @if(array_key_exists('children', $info))
                            <div class="children">@foreach($info['children'] as $child)
                                <x-admin.message-single top_id="{{ $info['parent']['message_id'] }}" :info="$child"/>
                            @endforeach</div>
                        @endif
                    </div>
                @endforeach

                <div id="compose-message-reply" class="collapse compose reply" wire:ignore.self>
                    <h4 class="section-heading">Reply to this message</h4>

                    <x-admin.message-compose id="reply" :actionable="$actionable" />
                </div>

                <div id="compose-message" class="collapse compose" data-bs-parent="#admin-messages" wire:ignore.self>
                    <h4 class="section-heading">Compose a message</h4>

                    <x-admin.message-compose id="all" :actionable="$actionable" />
                </div>
            </div>
        </div>
    </div>
</div>
