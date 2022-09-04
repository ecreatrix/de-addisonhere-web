<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Wa\Laramessage\Models\Message;
use Wa\Laramessage\Models\MessageUser;

class MessageUserFactory extends Factory {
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

        $created = $this->faker->dateTimeBetween( '-3 months', '+ 2 months' );
        return [
            //'id'           => MessageUser::latest()->first()->id + 1,
            'created_at'   => $created,
            'last_read_at' => null,
            'edited_at'    => null,
            'message_id'   => Message::inRandomOrder()->first()->id,
            'user_id'      => $sender,

            'next_id'      => null,
            'previous_id'  => null,
        ];
    }

    public function edited_at() {
        return $this->state( function ( array $attributes ) {
            $created = $attributes['created_at'];

            return [
                'edited_at' => $this->faker->dateTimeBetween( $created, $created->format( 'Y-m-d H:i:s' ) . ' +2 weeks' ),
            ];
        } );
    }

    public function has_next( $message ) {
        //clock( $message );
        return $this->state( function ( array $attributes, $message ) {
            //clock( $message );
            return [
                'next_id' => $message->id,
            ];
        } );
    }

    public function has_previous( $message ) {
        return $this->state( function ( array $attributes, $message ) {
            return [
                'previous_id' => $message->id,
            ];
        } );
    }

    public function has_previous_and_next( $message1, $message2 ) {
        return $this->state( function ( array $attributes, $message1, $message2 ) {
            return [
                'previous_id' => $message1->id,
                'next_id'     => $message2->id,
            ];
        } );
    }

    public function newModel( array $attributes = [] ) {
        $model = new MessageUser();

        return new $model( $attributes );
    }

    public function read() {
        return $this->state( function ( array $attributes ) {
            $created = $attributes['created_at'];

            return [
                'last_read_at' => $this->faker->dateTimeBetween( $created, $created->format( 'Y-m-d H:i:s' ) . ' +2 weeks' ),
            ];
        } );
    }
}
