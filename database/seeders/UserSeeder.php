<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder {
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        \App\Models\User::factory()->alyx()->create();

        \App\Models\User::factory()->jai()->create();

        \App\Models\User::factory()->testTutor()->create();

        \App\Models\User::factory()->testTutee()->create();

        \App\Models\User::factory( 30 )->unverified()->create();

        $users = \App\Models\User::all();

        foreach ( $users as $user ) {
            $random_user_category = rand( 0, 1 );

            if ( 'alyx' === $user->username || 'jai' === $user->username ) {
                \App\Models\Admin::factory()->for( $user )->create();
            } else {
                $random_tutor_id   = \App\Models\Tutor::inRandomOrder()->first()->user->id;
                $random_tutee_id   = \App\Models\Tutor::inRandomOrder()->first()->user->id;
                $tutor_tutee_args1 = ['tutor_id' => $random_tutor_id, 'tutee_id' => $random_tutee_id];

                $random_tutor_id   = \App\Models\Tutor::inRandomOrder()->first()->user->id;
                $random_tutee_id   = \App\Models\Tutor::inRandomOrder()->first()->user->id;
                $tutor_tutee_args2 = ['tutor_id' => $random_tutor_id, 'tutee_id' => $random_tutee_id];

                if ( 'testTutor' === $user->username ) {
                    \App\Models\Tutor::factory()->for( $user )->create();

                    $tutor_tutee_args1['tutor_id'] = $user->id;
                    $tutor_tutee_args2['tutor_id'] = $user->id;
                } else if ( 'testTutee' === $user->username ) {
                    \App\Models\Tutee::factory()->for( $user )->create();

                    $tutor_tutee_args1['tutee_id'] = $user->id;
                    $tutor_tutee_args2['tutee_id'] = $user->id;
                } else if ( $random_user_category ) {
                    \App\Models\Tutor::factory()->for( $user )->create();

                    $tutor_tutee_args1['tutor_id'] = $user->id;
                    $tutor_tutee_args2['tutor_id'] = $user->id;
                } else {
                    \App\Models\Tutee::factory()->for( $user )->create();

                    $tutor_tutee_args1['tutee_id'] = $user->id;
                    $tutor_tutee_args2['tutee_id'] = $user->id;
                }

                \App\Models\TutorTutee::create( $tutor_tutee_args1 );
                \App\Models\TutorTutee::create( $tutor_tutee_args2 );
            }
        }
    }
}
