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
use Wa\Laramessage\Models\MessageTag;

class Messages extends Component {
    public $mounted = false, $messages = [], $users = [], $active_chain = false, $active_message = false;

    public function actions_activate( $top_id, $id ) {
        $this->active_message = $id;
        $this->active_chain   = $top_id;

        //clock( 'chain: ' . $this->active_chain . ', activate: ' . $this->active_message );

        return session()->flash( 'dashboard-updated-messages', true );
    }

    public function actions_delete( $top_id, $id ) {
        clock( 'actions_delete ' );

        $this->actions_activate( $top_id, $id );
    }

    public function actions_read( $top_id, $id, $read ) {
        $this->actions_activate( $top_id, $id );

        $user = auth()->user();

        $date = null;
        if ( $read ) {
            $date = now();
        }

        $messages = Message::whereId( $top_id )->orWhere( 'parent_id', $top_id )->get();
        foreach ( $messages as $message ) {
            $meta               = MessageMeta::where( [['user_id', $user->id], ['message_id', $message->id]] )->first();
            $meta->last_read_at = $date;

            $meta->save();
            $this->update_messages( $message );
        }

    }

    public function actions_reset() {
        clock( 'actions_reset ' . $this->active_chain . ' ' . $this->active_message );
        if ( $this->active_message ) {
            clock( 'reset' );
            //$message = Message::whereId( $this->active_message )->first();
            //$this->update_messages( $message );

            //$this->active_message = false;
            //$this->active_chain   = false;
        }

        return session()->flash( 'dashboard-updated-messages', true );
    }

    public function actions_tags( $top_id, $id, $status = null ) {
        $this->actions_activate( $top_id, $id );

        $user = auth()->user();

        $message = Message::whereId( $id )->first();

        $tags = $message->tags_by_user;

        $archived = $tags->where( 'tag', 'archive' )->first();
        $reported = $tags->where( 'tag', 'report' )->first();
        if ( $archived && 'unarchive' === $status ) {
            $archived->delete();
        } else if ( $reported && 'unreport' === $status ) {
            $reported->delete();
        } else {
            $new = MessageTag::create( ['user_id' => $user->id, 'message_id' => $id, 'tag' => $status] );
        }

        $this->update_messages( $message );
    }

    public function get_children( $user, $message, &$children ) {
        $child = $message->child;

        if ( null == $child ) {
            // Stop searching for more
            return $children;
        } else {
            // Get next child
            $message_id = $child->id;
            $created_at = $child->created_at->getTimestamp();
            $key        = $created_at;

            $children[] = $this->get_info( $user, $child );
            return $this->get_children( $user, $child, $children );
        }
    }

    public function get_classes( $mounting, $top_id, $message_id, $type = false ) {
        $user      = auth()->user();
        $message   = Message::whereId( $message_id )->first();
        $sender    = $message->user;
        $parent    = $message->parent;
        $child     = $message->child;
        $meta      = $message->metas();
        $tags      = $message->tags_by_user()->pluck( 'tag' )->all();
        $parent_id = $parent ? $parent->id : false;
        $child_id  = $child ? $child->id : false;

        $classes = ['single', 'message-' . $message_id];

        $classes[] = $parent_id ? 'has-parent parent-' . $parent_id : 'no-parent';

        $classes[] = $child_id ? 'has-child child-' . $child_id : 'no-child';

        $classes[] = NULL != $meta->last_read_at ? 'read' : 'unread';

        $classes[] = $sender->id === $user->id ? 'sender' : 'recipient';

        $classes[] = is_countable( $tags ) && count( $tags ) > 0 ? implode( ' ', $tags ) : 'no-tags';

        $classes = implode( ' ', array_filter( $classes ) );

        $button_classes   = $classes;
        $detailed_classes = $classes;

        clock( $this->active_chain . ' current chain: ' . $parent_id . ', ' . $this->active_message . ' current read: ' . $message_id );
        if ( $mounting ) {
            clock( 'collapse' );
            //$button_classes   = $classes . ' collapsed';
            //$detailed_classes = $classes . ' collapse';
        }

        if ( 'button' === $type ) {
            return $button_classes;
        } else if ( 'collapsable' === $type ) {
            return $detailed_classes;
        } else {
            return $classes;
        }
    }

    public function get_info( $user, $message, $mounting = false ) {
        $message_id = $message->id;
        $sender     = $message->user;
        $recipients = $message->recipients;
        $parent     = $message->parent;
        $child      = $message->child;
        $meta       = $message->metas();
        $tags       = $message->tags_by_user()->pluck( 'tag' )->all();
        $created_at = $message->created_at;

        $parent_id = $parent ? $parent->id : $message_id;
        $child_id  = $child ? $child->id : false;
        //if ( ! $this->active_chain ||
        //    ! $parent_id && $this->active_message != $message_id
        //) {
        //$button_classes[]   = 'collapsed';
        //$detailed_classes[] = 'collapse';
        //}

        //$classes = $this->get_classes( $user, $message_id, $parent_id, $child_id, $meta, $sender, $tags );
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
                'tags'        => $tags,
                'sender'      => $sender->toArray(),
                'recipients'  => $recipients->toArray(),
                //'single_classes'   => $this->get_classes( $mounting, $parent_id, $message_id ),
                //'button_classes'   => $this->get_classes( $mounting, $parent_id, $message_id, 'button' ),
                //'detailed_classes' => $this->get_classes( $mounting, $parent_id, $message_id, 'collapsable' ),
            ];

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

            $info = $this->get_info( $user, $message, true );
            $key  = $created_at;

            $messages[$key] = $this->get_info( $user, $message, true );
            //$messages[$key]['button_classes']   = $messages[$key]['button_classes'] . ' collapsed';
            //$messages[$key]['detailed_classes'] = $messages[$key]['detailed_classes'] . ' collapse';
            if ( $child ) {
                $children                   = [];
                $messages[$key]['children'] = $this->get_children( $user, $message, $children );
            }
        }
        $this->mounted  = true;
        $this->messages = $messages;
        //clock( $messages );
    }

    public function render() {
        return view( 'livewire.dashboard.messages' );
    }

    public function update_messages( $message ) {
        $user = auth()->user();

        $child = $message->child;
        $key   = $message->created_at->getTimestamp();

        if ( $child ) {
            $children                         = [];
            $this->messages[$key]['children'] = $this->get_children( $user, $message, $children );
            //$this->messages[$key]['active_chain']   = $message->parent && $this->active_chain == $message->parent->id;
            //$this->messages[$key]['active_message'] = $this->active_message == $message->id;
            clock( $this->messages[$key]['children'] );
        } else if ( ! $message->parent ) {
            $this->messages[$key]                         = $this->get_info( $user, $message );
            $this->messages[$key]['active_chain_current'] = $this->active_chain;
            $this->messages[$key]['active_chain']         = $message->parent && $this->active_chain == $message->parent->id;
            $this->messages[$key]['active_message']       = $this->active_message == $message->id;
            clock( $this->messages[$key] );
        }

    }
}
