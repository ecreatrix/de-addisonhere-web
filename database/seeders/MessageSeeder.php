<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Wa\Laramessage\Models\Message;
use Wa\Laramessage\Models\MessageAttachment;
use Wa\Laramessage\Models\MessageMeta;
use Wa\Laramessage\Models\MessageRecipient;
use Wa\Laramessage\Models\MessageUser;

class MessageSeeder extends Seeder {
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        $users = \App\Models\User::all();

        // Randomize message creation by user
        foreach ( $users as $sender ) {
            $messages = Message::factory( 5 )->for( $sender )->create();

            foreach ( $messages as $message ) {
                $recipient = User::inRandomOrder()->first();

                MessageRecipient::factory( 1 )->for( $message )->set( 'sender_id', $sender->id )->set( 'recipient_id', $recipient->id )->create()->first();

                $message_user_sender    = MessageUser::factory( 1 )->for( $message )->for( $sender );
                $message_user_recipient = MessageUser::factory( 1 )->for( $message )->for( $recipient );
                $factory_collection     = collect( [$message_user_sender, $message_user_recipient] );

                // Set message to as if it were sent from  multiple recipients
                $multiple_recipients = rand( 1, 100 );
                while ( $multiple_recipients < 10 ) {
                    $recipient = User::inRandomOrder()->first();

                    MessageRecipient::factory( 1 )->for( $message )->set( 'sender_id', $sender->id )->set( 'recipient_id', $recipient->id )->create()->first();

                    $message_user_recipient = MessageUser::factory( 1 )->for( $message )->for( $recipient );
                    $factory_collection     = $factory_collection->add( $message_user_recipient );

                    $multiple_recipients = rand( 1, 100 );
                }

                // Can't link via factories because it will choose at random instead of linking messages in order so set all factories based on one random value to make sure they match
                $random_message_user  = MessageUser::whereNull( ['next_id', 'previous_id'] )->inRandomOrder()->first();
                $random_message2_user = MessageUser::whereNull( ['next_id', 'previous_id'] )->inRandomOrder()->first();
                $message_chain_type   = rand( 1, 100 );

                foreach ( $factory_collection as $factory ) {
                    if ( ! $factory ) {
                        continue;
                    }

                    $read_state = rand( 1, 100 );
                    if ( $read_state < 70 ) {
                        $factory = $factory->read();
                    }

                    $edited = rand( 1, 100 );
                    if ( $edited < 5 ) {
                        // If it's edited, it must have been read
                        $factory = $factory->read()->edited_at();
                    }

                    if ( $random_message_user && $message_chain_type < 40 ) {
                        // Has next message
                        $has_next = $factory->set( 'next_id', $random_message_user->id )->create()->first();

                        $random_message_user->previous_id = $has_next->id;
                        $random_message_user->save();

                    } else if ( $random_message_user && $message_chain_type < 80 ) {
                        // Has previous message
                        $has_previous = $factory->set( 'previous_id', $random_message_user->id )->create()->first();

                        $random_message_user->next_id = $has_previous->id;
                        $random_message_user->save();
                    } else if ( $random_message_user && $random_message2_user ) {
                        // Has next and previous message
                        $has_next = $factory->set( 'next_id', $random_message_user->id )->create()->first();

                        $random_message_user->previous_id = $has_next->id;
                        $random_message_user->save();

                        $has_previous = $factory->set( 'previous_id', $random_message2_user->id )->create()->first();

                        $random_message2_user->next_id = $has_previous->id;
                        $random_message2_user->save();
                    } else {
                        $factory->create();
                    }
                }

                $attachment_chance = rand( 1, 100 );
                if ( $attachment_chance < 500 ) {
                    $attachments = MessageAttachment::factory( 1 )->for( $message )->create();
                }
            }
            //break;
        }
    }
}