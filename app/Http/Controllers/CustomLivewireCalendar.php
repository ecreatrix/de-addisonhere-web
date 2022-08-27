<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Wa\LivewireCalendar\LivewireCalendar;

class CustomLivewireCalendar extends LivewireCalendar {
    public function onDayClick( $year, $month, $day ) {
        //
    }

    public function onEventClick( $eventId ) {
        //
    }

    public function onEventDropped( $eventId, $year, $month, $day ) {
        return [
            'eventId' => $eventId,
            'year'    => $year,
            'month'   => $month,
            'day'     => $day,
        ];

        $new_date = Carbon::create( $year . '-' . $month . '-' . $day );

        $event = $this->events()->first( function ( $value ) use ( $eventId ) {
            return $value['id'] == $eventId;
        } );

        $event['date'] = $new_date;
        clock( $event );
    }
}
