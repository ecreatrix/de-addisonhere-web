<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration {
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::dropIfExists( 'users' );
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create( 'users', function ( Blueprint $table ) {
            $table->id();

            $table->string( 'username' )->unique();
            $table->string( 'firstName' );
            $table->string( 'lastName' );
            $table->string( 'phone' );

            $table->string( 'email' )->unique();
            $table->timestamp( 'email_verified_at' )->nullable();

            $table->string( 'address' );
            $table->string( 'city' );
            $table->string( 'province' );
            $table->string( 'postalCode' );

            $table->string( 'password' );

            $table->foreignId( 'tutor_id' )
                  ->references( 'id' )->on( 'tutors' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->foreignId( 'tutee_id' )
                  ->references( 'id' )->on( 'tutees' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->foreignId( 'assessment_id' )
                  ->references( 'id' )->on( 'tutors_assessments' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->rememberToken();
            $table->timestamps();
        } );
    }
};
