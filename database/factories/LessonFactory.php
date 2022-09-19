<?php

namespace Database\Factories;

use App\Models\LessonRequest;
use App\Models\Tutee;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory {
    public function configure() {
        return $this->afterMaking( function ( User $user ) {
            //
        } )->afterCreating( function ( User $user ) {
            $random_creator = $this->tutor_id;
            LessonRequest::factory()->set( 'user_id', $random_creator )->create();
        } );
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition() {
        $created = $this->faker->dateTimeBetween( '-3 months', '+ 2 months' );

        $status = [
            'payment-pending',
            'booked',
            'no-payment',
            'payment-received',
        ];

        return [
            'created_at'  => $created,
            'tutor_id'    => Tutor::inRandomOrder()->first()->user->id,
            'tutee_id'    => Tutee::inRandomOrder()->first()->user->id,
            'timeslot'    => $this->faker->dateTimeBetween( '-3 months', '+ 2 months' ),
            'cost'        => $this->faker->numberBetween( 100, 800 ),
            'status'      => $status[array_rand( $status )],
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
