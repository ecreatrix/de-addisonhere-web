<div id="admin-messages" class="collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'messages')) show @endif">
    <div class="layout-item">
        <h4>Messages</h4>

        <div class="row">
            <div class="col-4 users">
                @foreach($users as $user)
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#messages-collapse-{{ $user['id'] }}" aria-expanded="true" aria-controls="messages-collapse-{{ $user['id'] }}">{{ $user['name'] }}</button>
                @endforeach
            </div>
            <div class="col-8 all-messages">
                @foreach($messages as $user_id => $user)
                    <div id="messages-collapse-{{ $user_id }}" class="messages collapse" data-bs-parent="#admin-messages">
                        @foreach($user as $message)
                            <div class="messages">
                                <div class="single @if($message['pivot']['replied']) replied @endif">
                                    {{ $message['pivot']['description'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        { Form::select('recipient', $users) }}
    </div>
</div>