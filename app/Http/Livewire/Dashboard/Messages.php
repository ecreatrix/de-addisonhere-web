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

    public function get_info( $message, $user ) {
        $message_id = $message->id;
        $sender     = $message->user;
        $recipients = $message->recipients;
        $created_at = $message->created_at->getTimestamp();
        $parent     = $message->parent;
        $meta       = $message->metas();

        $classes = ['single', 'message-' . $message_id, 'collapsed'];
        //clock( $recipients );

        $array_key = $message_id;
        if ( $parent ) {
            $classes[] = 'has-parent';
            $array_key = $parent->id;
        }

        //clock( $meta );
        if ( NULL != $meta->last_read_at ) {
            $classes[] = 'read';
        }

        if ( $sender->user_id === $user->id ) {
            $classes[] = 'sender';
        } else {
            $classes[] = 'recipient';
        }

        //foreach ( $message_recipients as $recipient_object ) {
        //$recipient    = $recipient_object->recipient;
        //$recipients[] = $recipient;

        //$this->users[$recipient->id] = $recipient;
        //}

        return [
            'message'    => $message,
            'meta'       => $meta,
            'sender'     => $sender,
            'recipients' => $recipients,
            'classes'    => implode( ' ', $classes ),
        ];
    }

    public function mount() {
        $user = auth()->user();

        $messages_array = $user->all_messages();
        /*clock( $messages_array );
        foreach ( $messages_array as $test ) {
        clock( $test->id );
        }

        clock( 'received:' );
        $a = $user->received_messages()->get();
        clock( $a );
        foreach ( $a as $test ) {
        clock( $test->id );
        }

        clock( 'sent:' );
        $a = $user->sent_messages()->get();
        clock( $a );
        foreach ( $a as $test ) {
        clock( $test->id );
        }*/
        $users = User::where( 'id', 3 )->orWhere( 'id', 1 )->get();

        // Randomize message creation by user
        //$messages_collection = collect( [] );
        //foreach ( $users as $sender ) {
        //    $messages_collection = $messages_collection->add( Message::factory( 2 )->set( 'sender_id', $sender )->create()->first() );
        //}

        //$messages_collection = $messages_collection->all();
        //clock( $messages_collection );
        //foreach ( $messages_collection as $message ) {
        //    clock( $message );
        //}

        //return;
        $messages = [];
        foreach ( $messages_array as $message ) {
            $message_id = $message->id;
            $parent     = $message->parent;
            clock( $message_id );
            //clock( $message->recipients->first()->recipient );
            continue;

            $info = $this->get_info( $message, $user );
            //$messages[$message_id] = $info;

            $array_key = $message_id;
            if ( $parent ) {
                $array_key = $parent->id;
            }

            if ( $parent ) {
                $messages[$array_key]['children'][$message_id] = $info;
                //$messages[$array_key]['parent'][$parent->id]   = $this->get_info( $parent, $user );
            } else {
                //$message = Message::where( 'id', 3 )
                $messages[$message_id]['parent'] = $this->get_info( $message, $user );
            }
        }

        //clock( $this->messages );

        //ksort( $this->messages );
        //$this->messages = array_values( $messages );
        $this->messages = $messages;

        //clock( $this->messages );
    }

    public function render() {
        $this->messages = [];
        return view( 'livewire.dashboard.messages' );
    }
}
