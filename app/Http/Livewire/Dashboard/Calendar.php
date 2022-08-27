<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\Lesson;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Wa\LivewireCalendar\LivewireCalendar;

class Calendar extends LivewireCalendar {
    public $toasts = [];

    public function events(): Collection{
        $user          = Auth::user();
        $lessons_array = $user->lessons();

        $calendar_events = [];
        foreach ( $lessons_array as $key => $lesson ) {
            $calendar_events[] = [
                'id'          => $lesson->pivot->id,
                'title'       => $lesson->user->full_name(),
                'description' => $lesson->pivot->description,
                'date'        => Carbon::create( $lesson->pivot->timeslot ),
            ];
        }

        //clock( $lessons_array );
        //clock( $calendar_events );
        return collect( $calendar_events );
    }

    public function mount( $initialYear = null,
        $initialMonth = null,
        $weekStartsAt = null,
        $calendarView = null,
        $dayView = null,
        $eventView = null,
        $dayOfWeekView = null,
        $dragAndDropClasses = null,
        $beforeCalendarView = null,
        $afterCalendarView = null,
        $pollMillis = null,
        $pollAction = null,
        $dragAndDropEnabled = true,
        $dayClickEnabled = true,
        $eventClickEnabled = true,
        $extras = [] ) {
        $this->setCalendarStart( $weekStartsAt );

        $initialYear  = $initialYear ?? Carbon::today()->year;
        $initialMonth = $initialMonth ?? Carbon::today()->month;

        $this->startsAt = Carbon::createFromDate( $initialYear, $initialMonth, 1 )->startOfDay();
        $this->endsAt   = $this->startsAt->clone()->endOfMonth()->startOfDay();

        $this->calculateGridStartsEnds();

        $this->setupViews( $calendarView, $dayView, $eventView, $dayOfWeekView, $beforeCalendarView, $afterCalendarView );

        $this->setupPoll( $pollMillis, $pollAction );

        $this->dragAndDropEnabled = $dragAndDropEnabled;
        $this->dragAndDropClasses = $dragAndDropClasses ?? 'border border-primary border-1';

        $this->dayClickEnabled   = $dayClickEnabled;
        $this->eventClickEnabled = $eventClickEnabled;

        $this->month = Carbon::now()->format( 'F' );
        $this->afterMount( $extras );

        $this->toasts[] = [
            'id' => 'past-event', 'title' => 'Error', 'small' => '', 'body' => 'Past events can\'t be changed.',
        ];

        $this->toasts[] = ['id' => 'move-past', 'title' => 'Error', 'small' => '', 'body' => 'Events can\'t be moved into the past.',
        ];
    }

    public function onEventClick( $eventId ) {
        $lesson_item = Lesson::find( $eventId );

        clock( $lesson_item );
    }

    public function onEventDropped( $eventId, $dateString, $year, $month, $day ) {
        $lesson_item       = Lesson::find( $eventId );
        $original_timeslot = Carbon::parse( $lesson_item->timeslot )->toDateString();

        $new_timeslot = Carbon::create( $dateString )->toDateString();

        $now = Carbon::now()->toDateString();

        if ( $original_timeslot < $now ) {
            // Event happened in the past, can't be moved
            clock( $original_timeslot < Carbon::now() );
            $this->dispatchBrowserEvent( 'toast-added', ['eventId' => $eventId, 'toastId' => '#past-event'] );

            return session()->flash( 'updated-calendar', false );
        } else if ( $new_timeslot < $now ) {
            // Future event happened trying to be moved to past, can't be moved
            $this->dispatchBrowserEvent( 'toast-added', ['eventId' => $eventId, 'toastId' => '#move-past'] );

            return session()->flash( 'updated-calendar', false );
        } else {
            $lesson_item->timeslot = $new_timeslot;
            $lesson_item->save();

            return session()->flash( 'updated-calendar', true );
        }

        //$this->events();

        //Lesson::create( ['tutor_id' => 1, 'tutee_id' => 1, 'cost' => '100', 'date' => date( 'Y-m-d H:i:s', strtotime( date() ) ), 'status' => 'pending'] );
        //clock( $this->events() );

        //return collect( $calendar_events );
    }

    public function render() {
        $events = $this->events();
        //clock( $events[0]['date'] );
        //clock( $this->monthGrid() );

        return view( 'livewire.dashboard.calendar' )
            ->with( [
                'componentId'     => $this->id,
                'monthGrid'       => $this->monthGrid(),
                'events'          => $events,
                'getEventsForDay' => function ( $day ) use ( $events ) {
                    return $this->getEventsForDay( $day, $events );
                },
            ] );
    }

    public function setCalendarStart( $weekStartsAt = null ) {
        $user          = Auth::user();
        $start_of_week = $user->opt_calendar_start;

        if ( 'MONDAY' === $start_of_week ) {
            $start_of_week = Carbon::MONDAY;
        } else if ( 'TUESDAY' === $start_of_week ) {
            $start_of_week = Carbon::TUESDAY;
        } else if ( 'WEDNESDAY' === $start_of_week ) {
            $start_of_week = Carbon::WEDNESDAY;
        } else if ( 'THURSDAY' === $start_of_week ) {
            $start_of_week = Carbon::THURSDAY;
        } else if ( 'FRIDAY' === $start_of_week ) {
            $start_of_week = Carbon::FRIDAY;
        } else if ( 'SATURDAY' === $start_of_week ) {
            $start_of_week = Carbon::SATURDAY;
        } else if ( 'SUNDAY' === $start_of_week ) {
            $start_of_week = Carbon::SUNDAY;
        }

        $this->weekStartsAt = $weekStartsAt ?? $start_of_week;
        $this->weekEndsAt   = Carbon::SUNDAY == $this->weekStartsAt ? Carbon::SATURDAY
        : collect( [0, 1, 2, 3, 4, 5, 6] )->get( $this->weekStartsAt + 6 - 7 );
    }
}
