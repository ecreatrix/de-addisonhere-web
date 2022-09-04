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
            } else if ( 'testTutor' === $user->username ) {
                \App\Models\Tutor::factory()->for( $user )->create();
            } else if ( 'testTutee' === $user->username ) {
                \App\Models\Tutee::factory()->for( $user )->create();
            } else if ( $random_user_category ) {
                \App\Models\Tutor::factory()->for( $user )->create();
            } else {
                \App\Models\Tutee::factory()->for( $user )->create();
            }
        }
    }
}
