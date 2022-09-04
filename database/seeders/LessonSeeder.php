<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder {
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        \App\Models\Lesson::factory( 75 )->create();
        \App\Models\Lesson::factory( 10 )->testTutor()->create();
        \App\Models\Lesson::factory( 10 )->testTutee()->create();
    }
}
