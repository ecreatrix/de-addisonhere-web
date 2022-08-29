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
        \App\Models\User::factory()->alyx()->create()->each( function ( $user ) {
            \App\Models\Admin::factory()->for( $user )->create();
        } );

        \App\Models\User::factory()->jai()->create()->each( function ( $user ) {
            \App\Models\Admin::factory()->for( $user )->create();
        } );

        \App\Models\User::factory()->testTutor()->create()->each( function ( $user ) {
            \App\Models\Tutor::factory()->for( $user )->create();
        } );

        \App\Models\User::factory()->testTutee()->create()->each( function ( $user ) {
            \App\Models\Tutee::factory()->for( $user )->create();
        } );

        \App\Models\User::factory( 15 )->unverified()->create()->each( function ( $user ) {
            $random_user_category = rand( 0, 1 );

            if ( $random_user_category ) {
                \App\Models\Tutor::factory()->for( $user )->create();
            } else {
                \App\Models\Tutee::factory()->for( $user )->create();
            }
        } );
    }
}
