<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {()
/**
 * Reverse the migrations.
 *
 * @return void
 */
    public function down() {
        Schema::dropIfExists( 'tutor_assessments' );
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create( 'tutor_assessments', function ( Blueprint $table ) {
            $table->id();
            $table->timestamps();

        } );
    }
};
