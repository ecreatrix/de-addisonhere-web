<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Wa\Laramessage\Models;

class CreateMessagesChainsTable extends Migration {
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::dropIfExists( 'messages_chains' );
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create( 'messages_chains', function ( Blueprint $table ) {
            $table->id();

            $table->foreignId( 'message_id' )
                  ->references( 'id' )->on( 'messages' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->foreignId( 'sender_id' )
                  ->references( 'id' )->on( 'users' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->foreignId( 'recipient_id' )
                  ->references( 'id' )->on( 'users' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->foreignId( 'next_id' )->nullable()
                  ->references( 'id' )->on( 'messages_metas' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->foreignId( 'previous_id' )->nullable()
                  ->references( 'id' )->on( 'messages_metas' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->timestamps();
        } );
    }
};
