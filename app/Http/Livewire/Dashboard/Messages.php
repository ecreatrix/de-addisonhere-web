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
    public $messages = [], $users = [], $active_chain = false, $active_message = false;

    public function actions_activate( $top_id, $id ) {
        $this->active_message = $id;
        $this->active_chain   = $top_id;

        $this->initial_render = false;

        //clock( 'chain: ' . $this->active_chain . ', activate: ' . $this->active_message );

        return session()->flash( 'dashboard-updated-messages', true );
    }

    public function actions_archive( $top_id, $id ) {
        $user                 = auth()->user();
        $this->active_message = false;
        $this->active_chain   = false;

        //clock( 'chain: ' . $top_id . ', read: ' . $id );
        $messages = Message::whereId( $id )->get();
        //clock( $messages );
        foreach ( $messages as $message ) {
            $meta         = MessageMeta::where( [['user_id', $user->id], ['message_id', $message->id]] )->first();
            $meta->status = 'archive';
            $meta->save();
        }

        return session()->flash( 'dashboard-updated-messages', true );
    }

    public function actions_read( $top_id, $id ) {
        clock( 'chain: ' . $top_id . ', read: ' . $id );
        $this->actions_read_updating( $top_id, $id, now() );
    }

    public function actions_read_updating( $top_id, $id, $date = null ) {
        $user = auth()->user();

        $messages = Message::whereId( $top_id )->orWhere( 'parent_id', $top_id )->get();
        foreach ( $messages as $message ) {
            $meta               = MessageMeta::where( [['user_id', $user->id], ['message_id', $message->id]] )->first();
            $meta->last_read_at = $date;

            if ( 25 == $message->id ) {
                clock( $meta->last_read_at );
            }
            $meta->save();
        }

        return session()->flash( 'dashboard-updated-messages', true );
    }

    public function actions_reset() {
        $this->skipRender();

        $this->active_message = false;
        $this->active_chain   = false;
        return session()->flash( 'dashboard-updated-messages', true );
    }

    public function actions_unread( $top_id, $id ) {
        clock( 'chain: ' . $top_id . ', unread: ' . $id );
        $this->actions_read_updating( $top_id, $id );
    }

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

    public function get_classes( $message_id, $button = true ) {
        $user    = auth()->user();
        $message = Message::whereId( $message_id )->first();
        $meta    = MessageMeta::where( [['user_id', $user->id], ['message_id', $message_id]] )->first();
        $sender  = $message->user;
        $parent  = $message->parent;
        $child   = $message->child;

        $parent_id = $parent ? $parent->id : false;

        $classes = ['single', 'message-' . $message_id];

        $classes[] = $parent_id ? 'has-parent parent-' . $parent_id : null;

        $classes[] = $child ? 'has-child child-' . $child->id : null;

        $classes[] = NULL != $meta->last_read_at ? 'read' : null;
        if ( 25 == $message_id ) {
            clock( $meta->last_read_at );
        }

        $classes[] = $sender->id === $user->id ? 'sender' : 'recipient';

        $classes[] = NULL != $meta->status ? $meta->status : null;

        if ( ! $this->active_chain || $this->active_chain != $message_id && $this->active_message != $parent_id ) {
            if ( $button ) {
                $classes[] = 'collapsed';
            } else {
                $classes[] = 'collapse';
            }
        }

        return implode( ' ', array_filter( $classes ) );
    }

    public function get_info( $user, $message ) {
        $message_id = $message->id;
        $sender     = $message->user;
        $recipients = $message->recipients;
        $parent     = $message->parent;
        $child      = $message->child;
        $meta       = $message->metas();
        $created_at = $message->created_at;

        $classes = ['single', 'message-' . $message_id, 'collapsed'];

        $array_key = $message_id;

        if ( $message->user_permitted( $user ) ) {
            $info = [
                'message_id'  => $message_id,
                'parent_id'   => null == $parent ? false : $parent->id,
                'child_id'    => null == $child ? false : $child->id,
                'sender_name' => $sender->full_name(),
                'date'        => $created_at->format( 'M d, Y' ),
                'date_time'   => $created_at->format( 'M d, Y' ) . ' ' . $created_at->format( 'g:i A' ),
                'message'     => $message->toArray(),
                'meta'        => $meta->toArray(),
                'sender'      => $sender->toArray(),
                'recipients'  => $recipients->toArray(),
            ];

            //$info['classes'] = $this->get_classes( $info );
            return $info;
        }
    }

    public function mount() {
        $user = auth()->user();

        $messages_array = $user->all_messages();

        $users = User::where( 'id', 3 )->orWhere( 'id', 1 )->get();

        $messages = [];
        foreach ( $messages_array as $message ) {
            $message_id = $message->id;
            $parent     = $message->parent;
            $child      = $message->child;
            $created_at = $message->created_at->getTimestamp();

            $info = $this->get_info( $user, $message );
            $key  = $created_at;

            $messages[$key] = $info;
            if ( $child ) {
                $children                   = [];
                $messages[$key]['children'] = $this->get_children( $user, $message, $children );
            }
        }

        $this->messages = $messages;
    }

    public function render() {
        //$this->messages = [];
        return view( 'livewire.dashboard.messages' );
    }
}
