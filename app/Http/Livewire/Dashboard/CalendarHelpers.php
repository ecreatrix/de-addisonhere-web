<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\Lesson;
use Illuminate\Support\Str;
use Wa\LivewireCalendar\LivewireCalendarHelpers;

class CalendarHelpers extends LivewireCalendarHelpers {
    public static function event_class( $event ) {
        $parent_classes = parent::event_class( $event );
        $classes        = explode( ' ', $parent_classes );

        $lesson = Lesson::whereId( $event['id'] )->first();
        $status = $lesson->is_approved() ? $lesson->status : 'request pending';

        $classes[] = Str::slug( 'status-' . $status );

        return implode( ' ', $classes );
    }
}
