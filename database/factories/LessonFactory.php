<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory {
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition() {
        return [
            'tutor_id'    => \App\Models\Tutor::inRandomOrder()->first()->id,
            'tutee_id'    => \App\Models\Tutee::inRandomOrder()->first()->id,
            'timeslot'    => $this->faker->dateTimeBetween( '-3 months', '+ 2 months' ),
            'cost'        => $this->faker->numberBetween( 100, 800 ),
            'status'      => array_rand( ['payment-pending', 'booked', 'no-payment', 'payment-received'] ),
            'description' => $this->faker->sentence(),
        ];
    }

    public function testTutee() {
        return $this->state( function ( array $attributes ) {
            return [
                'tutor_id' => 4,
            ];
        } );
    }

    public function testTutor() {
        return $this->state( function ( array $attributes ) {
            return [
                'tutor_id' => 3,
            ];
        } );
    }
}
