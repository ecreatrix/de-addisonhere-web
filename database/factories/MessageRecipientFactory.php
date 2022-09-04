<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Wa\Laramessage\Models\Message;
use Wa\Laramessage\Models\MessageRecipient;
use Wa\Laramessage\Models\MessageUser;

class MessageRecipientFactory extends Factory {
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
        ];
    }

    public function newModel( array $attributes = [] ) {
        $model = new MessageRecipient();

        return new $model( $attributes );
    }
}
