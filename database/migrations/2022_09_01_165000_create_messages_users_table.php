<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessagesUsersTable extends Migration {
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::dropIfExists( 'messages_users' );
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create( 'messages_users', function ( Blueprint $table ) {
            $table->id();
            //$table->bigInteger( 'id' )->autoIncrement();

            //$table->primary( ['message_id', 'user_id'] );

            $table->foreignId( 'message_id' )->nullable()
                  ->references( 'id' )->on( 'messages' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->foreignId( 'user_id' )
                  ->references( 'id' )->on( 'users' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->string( 'next_id' )->nullable()
                  ->references( 'id' )->on( 'messages_users' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );
            $table->string( 'previous_id' )->nullable()
                  ->references( 'id' )->on( 'messages_users' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->dateTime( 'edited_at' )->nullable();
            $table->dateTime( 'last_read_at' )->nullable();
            $table->timestamps();
        } );
    }
};
