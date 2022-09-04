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
use Wa\Laramessage\Models\MessageRecipient;
use Wa\Laramessage\Models\MessageUser;

class Messages extends Component {
    public $messages = [], $users = [];

    public function message_info( $user_message, $message, $user ) {
        return;
        $message_id = $message->id;

        $other_user = $this->message_other_user( $user_message, $user );

        if ( $user_message->sender_id === $user->id ) {
            $single_array['type'] = 'sender';
        } else {
            $single_array['type'] = 'receiver';
        }

        $classes = ['message', 'message-' . $message_id];
        //if ( $message->last_read_at ) {
        //    $classes[] = 'status-read';
        //}

        //if ( $message->deleted_at ) {
        //    $classes[] = 'status-deleted';
        //}

        //if ( $message->next ) {
        //    $classes[] = 'status-has-next';
        //}

        //if ( $message->previous ) {
        //    $classes[] = 'status-has-previous';
        //}

        return [
            'message_id' => $message_id,
            'classes'    => implode( ' ', $classes ),
            'obj'        => $message,
        ];

    }

    public function message_other_user( $user_message, $user ) {
        $sender   = $user_message->sender;
        $receiver = $user_message->receiver;

        if ( $sender->id === $user->id ) {
            $other_user = $receiver;
        } else {
            $other_user = $sender;
        }

        return $other_user;
    }

    public function mount() {
        $users = \App\Models\User::all();
        //$faker = \Faker\Factory::create();
        //$test  = $faker->unique()->numberBetween( 1, 9 );

        //clock( $test );
        return;

        //return;
        // Randomize message creation by user
        foreach ( $users as $sender ) {
            $message   = Message::factory( 1 )->for( $sender )->create()->first();
            $recipient = User::inRandomOrder()->first();

            $message_user_sender    = MessageUser::factory( 1 )->for( $message )->for( $sender );
            $message_user_recipient = MessageUser::factory( 1 )->for( $message )->for( $recipient );
            $factory_collection     = collect( [$message_user_sender, $message_user_recipient] );

            $multiple_recipients = rand( 1, 100 );
            while ( $multiple_recipients < 90 ) {
                $recipient = User::inRandomOrder()->first();

                $message_recipients = MessageRecipient::factory( 1 )->for( $message )->set( 'sender_id', $sender->id )->set( 'recipient_id', $recipient->id )->create()->first();

                $message_user_recipient = MessageUser::factory( 1 )->for( $message )->for( $recipient )->first();
                $factory_collection     = $factory_collection->add( $message_user_recipient );

                $multiple_recipients = rand( 1, 100 );
            }
            clock( $factory_collection );
            //clock( $messages->first()->id );
            break;
        }
        return;
        $random_user1 = User::inRandomOrder()->first();
        $random_user2 = User::inRandomOrder()->first();

        $message    = Message::factory( 1 )->for( $random_user1 )->create()->first();
        $message2   = Message::factory( 1 )->for( $random_user1 )->create()->first();
        $created_at = $message->created_at;
        $factory    = MessageUser::factory( 1 )->for( $message )->for( $random_user1 );

        $random_message  = MessageUser::whereNull( ['next_id', 'previous_id'] )->inRandomOrder()->first();
        $random_message2 = MessageUser::whereNull( ['next_id', 'previous_id'] )->inRandomOrder()->first();
        //clock( $random_message );
        $factory = $factory->set( 'next_id', $message->id );

        $factory = $factory->read()->create();
        clock( $factory );
        $user = Auth::user();
        return;
        //clock( Message::factory( 3 )->create() );
        $user_messages_array = $user->all_messages();

        foreach ( $user_messages_array as $user_message ) {
            //clock( $user_message );
            $message    = $user_message->message;
            $message_id = $message->id;
            $created_at = $message->created_at->getTimestamp();

            $other_user                   = $this->message_other_user( $user_message, $user );
            $this->users[$other_user->id] = [
                'name' => $other_user->full_name(),
            ];

            if ( null == $message->next && null == $message->previous ) {
                //Standalone message
                $this->messages[$message->id] = [
                    $this->message_info( $user_message, $message, $user ),
                ];
            } else if ( null == $message->next ) {
                //Has a next message
                $this->messages[$message->id] = [
                    $this->message_info( $user_message, $message, $user ),
                ];
            } else if ( null == $message->previous ) {
                //Has a previous message
                $this->messages[$message->id] = [
                    $this->message_info( $user_message, $message, $user ),
                ];
            }

            if ( $message->next ) {
                //$this->messages[$other_user->id][$created_at][] = 'status-has-next';
            }
        }
        //clock( $this->users );
        clock( $this->messages );
    }

    public function render() {
        return view( 'livewire.dashboard.messages' );
    }
}
