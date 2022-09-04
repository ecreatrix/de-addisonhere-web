<?php

return [
    'user_model'          => App\Models\User::class,
    'message_model'       => Wa\Laramessage\Models\Message::class,
    'message_user_model'  => Wa\Laramessage\Models\MessageUser::class,

    /**
     * Define custom database table names - without prefixes.
     */
    'messages_table'      => null,
    'messages_meta_table' => null,
];
