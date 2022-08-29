<?php

return [

    // 'user_model' => App\Models\User::class,

    'message_model'      => Wa\Laramessage\Models\Message::class,

    'participant_model'  => Wa\Laramessage\Models\Participant::class,

    'thread_model'       => Wa\Laramessage\Models\Thread::class,

    /**
     * Define custom database table names - without prefixes.
     */
    'messages_table'     => null,

    'participants_table' => null,

    'threads_table'      => null,
];
