<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\Admin;
use App\Models\Message;
use App\Models\Tutee;
use App\Models\Tutor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class Messages extends Component {
    public $messages = [], $users = [];

    public function mount() {
        $user           = Auth::user();
        $messages_array = $user->messages();

        foreach ( $messages_array as $message ) {
            $id            = $message['user_id'];
            $message_array = $message->toArray();

            $this->messages[$id][] = $message_array;

            $this->users[$id] = [
                'id'   => $id,
                'name' => $message->user->full_name(),
            ];
        }

        clock( $this->messages );
    }

    public function render() {
        return view( 'livewire.dashboard.messages' );
    }
}
