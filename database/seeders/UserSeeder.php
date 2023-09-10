<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Tutee;
use App\Models\Tutor;
use App\Models\TutorTutee;
use App\Models\User;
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
        User::factory()->alyx()->create();
        User::factory()->jai()->create();
        User::factory()->testTutor()->create();
        User::factory()->testTutee()->create();

        User::factory( 30 )->unverified()->create();

        $users = User::all();

        foreach ( $users as $user ) {
            $random_user_category = rand( 0, 1 );

            if ( 'alyx' === $user->username || 'jai' === $user->username ) {
                Admin::factory()->for( $user )->create();
            } else {
                $tutor_tutee = new TutorTutee();

                if ( 'testTutor' === $user->username ) {
                    $tutor = Tutor::factory()->for( $user )->create();
                } else if ( 'testTutee' === $user->username ) {
                    $tutee = Tutee::factory()->for( $user )->create();
                } else {
                    $tutor_tutee->tutor_user_id = Tutor::inRandomOrder()->first()->user->id;
                    $tutor_tutee->tutee_user_id = Tutee::inRandomOrder()->first()->user->id;

                    if ( $random_user_category ) {
                        Tutor::factory()->for( $user )->create();
                        $tutor_tutee->tutor_user_id = $user->id;
                    } else {
                        Tutee::factory()->for( $user )->create();
                        $tutor_tutee->tutee_user_id = $user->id;
                    }

                    $tutor_tutee->save();
                }
            }
        }
    }
}
