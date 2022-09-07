<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Wa\Laramessage\Models\Message;
use Wa\Laramessage\Models\MessageAttachment;
use Wa\Laramessage\Models\MessageMeta;
use Wa\Laramessage\Models\MessageRecipient;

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
            $messages = Message::factory( 1 )->for( $sender )->create();

            foreach ( $messages as $message ) {
                $recipient          = User::inRandomOrder()->first();
                $message_created_at = $message->created_at;

                MessageRecipient::factory( 1 )->for( $message )->set( 'sender_id', $sender->id )->set( 'recipient_id', $recipient->id )->set( 'created_at', $message_created_at )->create();

                $meta_sender        = MessageMeta::factory( 1 )->for( $message )->for( $sender )->create();
                $meta_recipient     = MessageMeta::factory( 1 )->for( $message )->for( $recipient );
                $factory_collection = collect( [$meta_recipient] );

                // Set message to as if it were sent from  multiple recipients
                $multiple_recipients = rand( 1, 100 );
                while ( $multiple_recipients < 10 ) {
                    $recipient = User::inRandomOrder()->first();

                    MessageRecipient::factory( 1 )->for( $message )->set( 'sender_id', $sender->id )->set( 'recipient_id', $recipient->id )->set( 'created_at', $message_created_at )->create();

                    $meta_recipient     = MessageMeta::factory( 1 )->for( $message )->for( $recipient );
                    $factory_collection = $factory_collection->add( $meta_recipient );

                    $multiple_recipients = rand( 1, 100 );
                }

                foreach ( $factory_collection as $factory ) {
                    $message_chain_type = rand( 1, 100 );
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
                        $factory = $factory->read()->updated_at();
                    }

                    $meta = $factory->create()->first();

                    // Randomize next/previous
                    $sender_is_user = rand( 1, 2 );
                    $random_user    = User::inRandomOrder()->first();
                    if ( 1 === $sender_is_user ) {
                        $recipient = $random_user;
                    } else {
                        $sender    = $random_user;
                        $recipient = $sender;
                    }

                    $message2 = Message::factory( 1 )->for( $sender );

                    $message2_recipient = MessageRecipient::factory( 1 )->set( 'sender_id', $sender->id )->set( 'recipient_id', $recipient->id )->set( 'created_at', $message_created_at );

                    $sender_meta    = MessageMeta::factory( 1 )->for( $sender );
                    $recipient_meta = MessageMeta::factory( 1 )->for( $recipient );

                    $has_next     = false;
                    $has_previous = false;
                    if ( $message_chain_type < 20 ) {
                        // Has next message
                        $has_next = true;
                    } else if ( $message_chain_type < 50 ) {
                        // Has previous message
                        //$has_previous = true;
                    } else if ( $message_chain_type < 65 ) {
                        // Has next and previous message
                        $has_next = true;
                        //$has_previous = true;
                    }

                    $has_next = true;
                    if ( $has_next ) {
                        $message2           = $message2->create()->first();
                        $message_created_at = $message2->created_at;

                        $message2_recipient->for( $message2 )->create();
                        //$meta;

                        //$sender_meta = $sender_meta->for( $message2 )->set( 'created_at', $message_created_at )->set( 'previous_id', $meta->id )->create()->first();

                        /*$existing_sender_meta = MessageMeta::where( [
                    ['message_id', '=', $message2->id],
                    ['user_id', '=', $sender->id],
                    ] )->get()->first();
                    $sender_meta = $sender_meta->for( $message2 )->set( 'created_at', $message_created_at );
                    if ( $existing_sender_meta ) {
                    $sender_meta = $sender_meta->set( 'previous_id', $existing_sender_meta->id );
                    }

                    $sender_meta = $sender_meta->create()->first();

                    $existing_recipient_meta = MessageMeta::where( [
                    ['message_id', '=', $message2->id],
                    ['user_id', '=', $recipient->id],
                    ] )->get()->first();
                    $recipient_meta = $recipient_meta->for( $message2 )->set( 'created_at', $message_created_at );
                    if ( $existing_recipient_meta ) {
                    $recipient_meta = $recipient_meta->set( 'previous_id', $existing_recipient_meta->id );
                    }

                    $recipient_meta = $recipient_meta->create()->first();

                    $message_metas = MessageMeta::where( 'message_id', $message->id )->get();
                    foreach ( $message_metas as $existing_meta ) {
                    if ( $existing_meta->user_id === $sender_meta->user_id ) {
                    $existing_meta->next_id = $sender_meta->id;
                    } else {
                    $existing_meta->next_id = $recipient_meta->id;
                    }

                    $existing_meta->save();
                    }*/
                    }

                    $sender_is_user = rand( 1, 2 );
                    $random_user    = User::inRandomOrder()->first();
                    if ( 1 === $sender_is_user ) {
                        $recipient = $random_user;
                    } else {
                        $sender    = $random_user;
                        $recipient = $sender;
                    }

                    if ( $has_previous ) {
                        $message2           = $message2->create()->first();
                        $message_created_at = $message2->created_at;

                        $message2_recipient->for( $message2 )->create();

                        $existing_sender_meta = MessageMeta::where( [
                            ['message_id', '=', $message2->id],
                            ['user_id', '=', $recipient->id],
                        ] )->get()->first();
                        $sender_meta = $sender_meta->for( $message2 )->set( 'created_at', $message_created_at )->set( 'next_id', $meta->id )->create()->first();

                        $existing_recipient_meta = MessageMeta::where( [
                            ['message_id', '=', $message2->id],
                            ['user_id', '=', $recipient->id],
                        ] )->get()->first();
                        $recipient_meta = $recipient_meta->for( $message2 )->set( 'created_at', $message_created_at )->set( 'next_id', $meta->id )->create()->first();

                        $message_metas = MessageMeta::where( 'message_id', $message->id )->get();
                        foreach ( $message_metas as $existing_meta ) {
                            if ( $existing_meta->user_id === $sender_meta->user_id ) {
                                $existing_meta->previous_id = $sender_meta->id;
                            } else {
                                $existing_meta->previous_id = $recipient_meta->id;
                            }

                            $existing_meta->save();
                        }
                    }
                }

                $attachment_chance = rand( 1, 100 );
                if ( $attachment_chance < 500 ) {
                    MessageAttachment::factory( 1 )->for( $message )->set( 'created_at', $message_created_at )->create();
                }
            }
            break;
        }
    }
}