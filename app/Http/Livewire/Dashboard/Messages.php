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

    public function get_children( $user, $message, &$children ) {
        $child = $message->child;
        //clock( $child );
        if ( null == $child ) {
            // Stop searching for more

            return $children;
        } else {
            // Get next child
            $message_id = $child->id;
            $created_at = $child->created_at->getTimestamp();
            $key        = $created_at;
            //$key        = $message_id;
            //clock( $key );

            $children[] = $this->get_info( $user, $child );
            return $this->get_children( $user, $child, $children );
        }
    }

    public function get_info( $user, $message ) {
        $message_id = $message->id;
        $sender     = $message->user;
        $recipients = $message->recipients;
        $parent     = $message->parent;
        $child      = $message->child;
        $meta       = $message->metas();

        $classes = ['single', 'message-' . $message_id, 'collapsed'];
        //clock( $recipients );

        $array_key = $message_id;
        if ( $parent ) {
            $classes[] = 'has-parent parent-' . $parent->id;
        }

        if ( $child ) {
            $classes[] = 'has-child child-' . $child->id;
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

        //clock( $message_id . ' ' . $message->user_permitted( $user ) . ' ' . $user === $sender );
        if ( $message->user_permitted( $user ) ) {
            return [
                'message'    => $message,
                'meta'       => $meta,
                'sender'     => $sender,
                'recipients' => $recipients,
                'classes'    => implode( ' ', $classes ),
            ];
        }
    }

    public function mount() {
        $user = auth()->user();

        $messages_array = $user->all_messages();
        foreach ( $messages_array as $test ) {
            //clock( $test->id );
        }

        /*clock( 'received:' );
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
            $child      = $message->child;
            $created_at = $message->created_at->getTimestamp();
            //clock( $message_id );

            $info = $this->get_info( $user, $message );
            $key  = $created_at;
            //$key  = $message_id;

            $messages[$key]['parent'] = $info;
            if ( $child ) {
                // Conversation
                //clock( 'message: ' . $message->id . ' by: ' . $message->sender_id . ' at: ' . $message->created_at->getTimestamp() . ' -> message ' . $child->id . ' by: ' . $child->sender_id . ' at: ' . $child->created_at->getTimestamp() );

                $children                   = [];
                $messages[$key]['children'] = $this->get_children( $user, $message, $children );
            }
        }

        //clock( $this->messages );

        //ksort( $this->messages );
        //$this->messages = array_values( $messages );
        $this->messages = $messages;
        //clock( $this->messages );

    }

    public function render() {
        //$this->messages = [];
        return view( 'livewire.dashboard.messages' );
    }
}
