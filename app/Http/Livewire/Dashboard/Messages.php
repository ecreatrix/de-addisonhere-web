<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\Admin;
use App\Models\Tutee;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Wa\Laramessage\Models\Message;
use Wa\Laramessage\Models\MessageAttachment;
use Wa\Laramessage\Models\MessageMeta;
use Wa\Laramessage\Models\MessageRecipient;

class Messages extends Component {
    public $messages = [], $users = [];

    public function mount() {
        $test = MessageMeta::where( [['message_id', '=', 1], ['user_id', '=', 1]] )->get()->first();
        clock( $test->id );
        return;

        $user_messages_array = $user->all_messages();

        foreach ( $user_messages_array as $user_message ) {
            $message = $user_message->message;

            $message_id         = $message->id;
            $sender             = $message->sender;
            $message_recipients = $message->recipients;
            $created_at         = $message->created_at->getTimestamp();

            $recipients               = [];
            $this->users[$sender->id] = $sender;

            $classes = ['single', 'message-' . $message_id, 'collapsed'];

            clock( $user_message->next );
            if ( $user_message->next ) {
                $classes[] = 'has-next';
                //clock( $user_message->next );
                clock( 'message: ' . $message_id . ', next: ' . $user_message->next->message_id );
            }

            if ( NULL != $user_message->last_read_at ) {
                $classes[] = 'read';
            }

            if ( $message->user_id === $user->id ) {
                $classes[] = 'sender';
            } else {
                $classes[] = 'recipient';
            }

            foreach ( $message_recipients as $recipient_object ) {
                $recipient    = $recipient_object->recipient;
                $recipients[] = $recipient;

                $this->users[$recipient->id] = $recipient;
            }

            $this->messages[$created_at] = [
                'message'    => $message,
                'meta'       => $user_message,
                'sender'     => $sender,
                'recipients' => $recipients,
                'classes'    => implode( ' ', $classes ),
            ];
        }

        //clock( $this->messages );
        ksort( $this->messages );
        //clock( $this->messages );
    }

    public function render() {
        return view( 'livewire.dashboard.messages' );
    }
}
