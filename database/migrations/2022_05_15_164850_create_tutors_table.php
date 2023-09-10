<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTutorsTable extends Migration {
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::dropIfExists( 'tutors' );
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create( 'tutors', function ( Blueprint $table ) {
            $table->id();

            $table->foreignId( 'user_id' )
                  ->references( 'id' )->on( 'users' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->string( 'gender' )->nullable();
            $table->string( 'age' )->nullable();
            $table->string( 'education' )->nullable();
            $table->string( 'availability' )->nullable();
            $table->string( 'travel' )->nullable();
            $table->string( 'nativeLanguage' )->nullable();

            $table->string( 'languages' )->nullable();
            $table->string( 'devices' )->nullable();

            $table->string( 'internetProficiency' )->nullable();

            $table->string( 'techTime' )->nullable();

            $table->json( 'software' )->nullable();
            $table->string( 'otherSoftware' )->nullable();

            $table->json( 'app' )->nullable();
            $table->string( 'otherApp' )->nullable();

            $table->json( 'appsUsed' )->nullable();
            $table->string( 'otherAppsUsed' )->nullable();

            $table->boolean( 'internetSolutions' )->nullable();
            $table->string( 'internetSolutionsExtra' )->nullable();

            $table->boolean( 'printerExperience' )->nullable();
            $table->string( 'printerExperienceExtra' )->nullable();

            $table->boolean( 'tutoringExperience' )->nullable();
            $table->string( 'tutoringExperienceExtra' )->nullable();

            $table->boolean( 'assistedRelativesExperience' )->nullable();
            $table->string( 'assistedRelativesExperienceExtra' )->nullable();

            $table->string( 'comments' )->nullable();

            $table->timestamps();
        } );
    }
};
