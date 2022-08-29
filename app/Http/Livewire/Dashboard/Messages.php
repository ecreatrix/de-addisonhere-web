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
        return;
        $user = Auth::user();
        //clock( $user->id );
        $messages_array = $user->all_messages();
        //clock( $messages_array );

        foreach ( $messages_array as $message ) {
            $id           = $message['user_id'];
            $single_array = $message->toArray();

            clock( $message->all_users() );

            $this->messages[$id][] = $single_array;

            $this->users[$id] = [
                'id' => $id,
                //'name' => $message->user->full_name(),
            ];
        }

        clock( $this->messages );
    }

    public function render() {
        return view( 'livewire.dashboard.messages' );
    }
}
