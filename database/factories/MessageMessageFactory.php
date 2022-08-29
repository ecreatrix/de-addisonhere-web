<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Wa\Laramessage\Models\Message;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MessageMessage>
 */
class MessageMessageFactory extends Factory {
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition() {
        return [
            //
        ];
    }

    public function has_next() {
        return $this->state( function ( array $attributes ) {
            return [
                'next_id' => Message::inRandomOrder()->first()->id,
            ];
        } );
    }

    public function has_previous() {
        return $this->state( function ( array $attributes ) {
            return [
                'previous_id' => Message::inRandomOrder()->first()->id,
            ];
        } );
    }

    public function has_previous_and_next() {
        return $this->state( function ( array $attributes ) {
            return [
                'previous_id' => \App\Models\Message::inRandomOrder()->first()->id,
                'next_id'     => \App\Models\Message::inRandomOrder()->first()->id,
            ];
        } );
    }
}
