<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Wa\Laramessage\Models\Message;
use Wa\Laramessage\Models\MessageMessage;
use Wa\Laramessage\Models\UserMessage;

class MessageSeeder extends Seeder {
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        Message::factory( 150 )->create();

        //MessageMessage::factory( 30 )->has_next()->create();
        //MessageMessage::factory( 30 )->has_previous()->create();
        //MessageMessage::factory( 20 )->has_previous_and_next()->create();

        //UserMessage::factory( 200 )->create();
    }
}
