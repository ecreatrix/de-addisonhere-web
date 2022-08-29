<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Wa\Laramessage\Models;

class CreateMessagesTable extends Migration {
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::dropIfExists( Models::table( 'messages' ) );
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create( 'messages', function ( Blueprint $table ) {
            $table->id();

            $table->dateTime( 'last_read' )->nullable();
            $table->json( 'tags' )->nullable();
            $table->longText( 'subject' )->nullable();
            $table->longText( 'body' )->nullable();

            $table->dateTime( 'deleted' )->nullable();

            $table->timestamps();
        } );
    }
}
