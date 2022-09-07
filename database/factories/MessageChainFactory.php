<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Wa\Laramessage\Models\Message;
use Wa\Laramessage\Models\MessageChain;
use Wa\Laramessage\Models\MessageUser;

class MessageChainFactory extends Factory {
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition() {
        $user_1 = \App\Models\User::inRandomOrder()->first()->id;
        $user_2 = \App\Models\User::inRandomOrder()->first()->id;

        $sender_chance = rand( 1, 100 );
        if ( $sender_chance < 50 ) {
            $sender   = $user_1;
            $receiver = $user_2;
        } else {
            $sender   = $user_2;
            $receiver = $user_1;
        }

        return [
            'message_id'   => Message::inRandomOrder()->first()->id,

            'sender_id'    => $sender,
            'recipient_id' => $receiver,

            'next_id'      => null,
            'previous_id'  => null,
        ];
    }

    public function has_next() {
        return $this->state( function ( array $attributes ) {
            $message_meta = MessageMeta::inRandomOrder()->first()->id;

            return [
                'next_id' => $message_meta,
            ];
        } );
    }

    public function has_previous() {
        return $this->state( function ( array $attributes ) {
            $message_meta = MessageMeta::inRandomOrder()->first()->id;

            return [
                'previous_id' => $message_meta,
            ];
        } );
    }

    public function has_previous_and_next() {
        return $this->state( function ( array $attributes ) {
            $message1_meta = MessageMeta::inRandomOrder()->first()->id;
            $message2_meta = MessageMeta::inRandomOrder()->first()->id;

            return [
                'previous_id' => $message1_meta,
                'next_id'     => $message2_meta,
            ];
        } );
    }

    public function newModel( array $attributes = [] ) {
        $model = new MessageChain();

        return new $model( $attributes );
    }
}
