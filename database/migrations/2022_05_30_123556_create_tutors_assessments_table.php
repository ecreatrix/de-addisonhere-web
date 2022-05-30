<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTutorsAssessmentsTable extends Migration {
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::dropIfExists( 'tutors_assessments' );
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create( 'tutor_assessments', function ( Blueprint $table ) {
            $table->id();

            $table->foreignId( 'user_id' )
                  ->references( 'id' )->on( 'users' )
                  ->onUpdate( 'cascade' )
                  ->onDelete( 'cascade' );

            $table->string( 'gender' );
            $table->string( 'age' );
            $table->string( 'education' );
            $table->string( 'availability' );
            $table->string( 'travel' );
            $table->string( 'nativeLanguage' );

            $table->string( 'languages' );
            $table->string( 'devices' );

            $table->string( 'internetProficiency' );

            $table->string( 'techTime' );

            $table->json( 'software' )->nullable();
            $table->string( 'otherSoftware' )->nullable();

            $table->json( 'app' )->nullable();
            $table->string( 'otherApp' )->nullable();

            $table->json( 'appsUsed' )->nullable();
            $table->string( 'otherAppsUsed' )->nullable();

            $table->boolean( 'internetSolutions' );
            $table->string( 'internetSolutionsExtra' )->nullable();

            $table->boolean( 'printerExperience' );
            $table->string( 'printerExperienceExtra' )->nullable();

            $table->boolean( 'tutoringExperience' );
            $table->string( 'tutoringExperienceExtra' )->nullable();

            $table->boolean( 'assistedRelativesExperience' );
            $table->string( 'assistedRelativesExperienceExtra' )->nullable();

            $table->string( 'comments' )->nullable();

            $table->timestamps();
        } );
    }
};
