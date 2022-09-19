<?php

namespace Database\Seeders;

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
        //$lessons = Lesson::all();

        \App\Models\LessonRequest::factory( 25 )->create();
        \App\Models\LessonRequest::factory( 5 )->testTutor()->create();
        \App\Models\LessonRequest::factory( 5 )->testTutee()->create();
    }
}
