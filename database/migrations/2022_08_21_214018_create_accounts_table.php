<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountsTable extends Migration {
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::dropIfExists( 'accounts' );
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create( 'accounts', function ( Blueprint $table ) {
            $table->id();
            $table->timestamps();

            $table->foreignId( 'tutor_id' )
                  ->references( 'id' )->on( 'tutors' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->foreignId( 'tutee_id' )
                  ->references( 'id' )->on( 'tutees' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->dateTime( 'date' )->nullable();
            $table->integer( 'cost' )->nullable();
            $table->string( 'status' )->nullable();
        } );
    }
};
