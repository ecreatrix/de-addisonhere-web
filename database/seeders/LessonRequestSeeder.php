<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\LessonRequest;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LessonRequestSeeder extends Seeder {
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        $lessons = Lesson::all();

        foreach ( $lessons as $lesson ) {
            LessonRequest::factory( 1 )->set( 'lesson_id', $lesson->id )->create();
        }

        //LessonRequest::factory( 25 )->create();
        //LessonRequest::factory( 5 )->testTutor()->create();
        //LessonRequest::factory( 5 )->testTutee()->create();
    }
}
