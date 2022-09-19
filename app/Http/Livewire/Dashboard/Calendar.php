<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\Lesson;
use App\Models\LessonRequest;
use App\Models\Tutee;
use App\Models\Tutor;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Wa\LivewireCalendar\LivewireCalendar;

class Calendar extends LivewireCalendar {
    public $toasts = [], $tutors = [], $tutees = [], $user, $calendarTutee, $calendarTutor, $calendarSubject, $calendarCost, $calendarBody, $calendarStatus, $calendarDatetime, $composeLessonStatus, $composeLessonID = null, $composeButtonText = 'Add';

    public function createLesson() {
        $validator = Validator::make( [
            'calendarTutee'    => $this->calendarTutee,
            'calendarTutor'    => $this->calendarTutor,
            'calendarCost'     => $this->calendarCost,
            //'calendarSubject'  => $this->calendarSubject,
            'calendarBody'     => $this->calendarBody,
            'calendarDatetime' => $this->calendarDatetime,
        ], [
            'calendarTutee'    => 'required',
            'calendarTutor'    => 'required',
            'calendarCost'     => 'required',
            //'calendarSubject'  => 'required|string',
            'calendarBody'     => 'required|string',
            'calendarDatetime' => 'required|string',
        ], [
            'calendarTutor.required'    => 'Please choose a tutor',
            'calendarTutee.required'    => 'Please choose a tutee',
            'calendarCost.required'     => 'Please enter the lesson cost',
            'calendarDatetime.required' => 'Please choose a date and time',
            //'calendarSubject.required'  => 'Please enter your subject',
            'calendarBody.required'     => 'Please enter your message',
        ] );

        if ( $validator->fails() ) {
            session()->flash( 'dashboard-alert-calendar-create', 'Please fix above errors and try again' );
            throw new ValidationException( $validator );
        }
        $this->resetErrorBag();

        $validator->validate();

        if ( $this->composeLessonID ) {
            $lesson = Lesson::find( $this->composeLessonID );

            $lesson->update( $this->form_params() );
            $lesson->save();
        } else {
            $lesson = Lesson::create( $this->form_params() );
        }

        if ( ! $lesson ) {
            // TODO send automatic email to admin with errors
            return session()->flash( 'dashboard-alert-calendar-create', 'Lesson was not created, please get in touch for help' );
        }

        $params = [
            'user_id'   => $this->user->id,
            'lesson_id' => $lesson->id,
        ];

        $request_approved_status = 'approved';
        if ( $this->user->is_tutor() ) {
            $params['tutor_status'] = $request_approved_status;
        } else if ( $this->user->is_tutee() ) {
            $params['tutee_status'] = $request_approved_status;
        } else if ( $this->user->is_admin() ) {
            $params['admin_status'] = $request_approved_status;
        }

        $lesson_request = LessonRequest::create( $params );

        if ( ! $lesson_request ) {
            // TODO send automatic email to admin with errors
            return session()->flash( 'dashboard-alert-calendar-create', 'Lesson was not created, please get in touch for help' );
        }

        $this->formClear();
        if ( 'Add' === $this->composeButtonText ) {
            session()->flash( 'dashboard-message-calendar-create', 'Your event was created' );
        } else {
            session()->flash( 'dashboard-message-calendar-create', 'Your event was updated' );
        }
        $this->composeButtonText = 'Add';
        return;
    }

    public function eventUpdatable( $lesson, $dateString, $dispatch = true ) {
        $now               = Carbon::now()->toDateString();
        $original_timeslot = Carbon::parse( $lesson->timeslot )->toDateString();
        $new_timeslot      = Carbon::create( $dateString )->toDateString();

        if ( $original_timeslot < $now ) {
            // Event happened in the past, can't be moved
            $dispatch && $this->dispatchBrowserEvent( 'toast-added', ['eventId' => $lesson->id, 'toastId' => '#past-event'] );
            return false;
        } else if ( $new_timeslot < $now ) {
            // Future event happened trying to be moved to past, can't be moved
            $dispatch && $this->dispatchBrowserEvent( 'toast-added', ['eventId' => $lesson->id, 'toastId' => '#move-past'] );
            return false;
        }

        return true;
    }

    public function events(): Collection{
        $lessons_array = $this->user->lessons();

        $calendar_events = [];

        foreach ( $lessons_array as $key => $lesson ) {
            $lesson_user = $lesson->lesson_user();
            $status      = $lesson->is_approved() ? $lesson->status : 'request pending';
            $lesson_time = Carbon::create( $lesson->timeslot )->format( 'Y-m-d H:i' );

            $calendar_events[] = [
                'id'          => $lesson->id,
                'title'       => $lesson_user->full_name(),
                'status'      => Str::replace( '-', ' ', Str::title( $status ) ),
                'status_slug' => Str::slug( 'status ' . $status ),
                'description' => $lesson->description,
                'date'        => Carbon::create( $lesson->timeslot ),
                'updatable'   => $this->eventUpdatable( $lesson, $lesson_time, false ),
            ];
        }

        return collect( $calendar_events );
    }

    public function formClear() {
        $this->calendarTutee    = null;
        $this->calendarTutor    = null;
        $this->calendarSubject  = null;
        $this->calendarCost     = null;
        $this->calendarBody     = null;
        $this->calendarDatetime = null;
        $this->composeLessonID  = null;

        if ( $this->user->is_tutor() ) {
            $this->calendarTutor = $this->user->id;
        } else if ( $this->user->is_tutee() ) {
            $this->calendarTutee = $this->user->id;
        }
    }

    public function form_params() {
        return [
            'tutor_id'    => $this->calendarTutor,
            'tutee_id'    => $this->calendarTutee,
            'cost'        => $this->calendarCost,
            'description' => $this->calendarBody,
            'timeslot'    => date( 'Y-m-d H:i:s', strtotime( $this->calendarDatetime ) ),
        ];
    }

    // TODO: only show approved events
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
        $this->user = Auth::user();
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

        $this->formClear();

        $tutees = Tutee::all();
        $tutors = Tutor::all();

        if ( $this->user->is_tutor() ) {
            $tutees = $this->user->assigned_tutees()->get();
            $tutors = [];
        } else if ( $this->user->is_tutee() ) {
            $tutees = [];
            $tutors = $this->user->assigned_tutees()->get();
        }

        foreach ( $tutees as $tutee ) {
            $label = $tutee->full_name();

            $this->tutees[$tutee->id] = $label;
        }

        foreach ( $tutors as $tutor ) {
            $label = $tutor->full_name();

            $this->tutees[$tutor->id] = $label;
        }
    }

    public function onEventClick( $lessonId ) {
        $lesson      = Lesson::find( $lessonId );
        $lesson_time = Carbon::create( $lesson->timeslot )->format( 'Y-m-d H:i' );

        if ( ! $this->eventUpdatable( $lesson, $lesson_time ) ) {
            return;
        }

        $this->composeButtonText = 'Update';

        //clock( $lesson );
        $this->composeLessonID  = $lessonId;
        $this->calendarTutee    = $lesson->tutee->id;
        $this->calendarTutor    = $lesson->tutor->id;
        $this->calendarSubject  = $lesson->subject;
        $this->calendarCost     = $lesson->cost;
        $this->calendarBody     = $lesson->description;
        $this->calendarDatetime = $lesson_time;

        //return session()->flash( 'dashboard-updated-calendar', true );
    }

    public function onEventDropped( $eventId, $dateString, $year, $month, $day ) {
        $lesson_item = Lesson::find( $eventId );

        if ( $this->eventUpdatable( $lesson_item, $dateString ) ) {
            $lesson_item->timeslot = Carbon::create( $dateString )->format( 'Y-m-d H:i' );
            $lesson_item->save();
        }

        //return session()->flash( 'dashboard-updated-calendar', true );

        //$this->events();

        //Lesson::create( ['tutor_id' => 1, 'tutee_id' => 1, 'cost' => '100', 'date' => date( 'Y-m-d H:i:s', strtotime( date() ) ), 'status' => 'pending'] );
        //clock( $this->events() );

        //return collect( $calendar_events );
    }

    public function render() {
        $events = $this->events();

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
        $start_of_week = $this->user->opt_calendar_start;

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

    public function setupViews( $calendarView = null,
        $dayView = null,
        $eventView = null,
        $dayOfWeekView = null,
        $beforeCalendarView = null,
        $afterCalendarView = null ) {
        $this->calendarView  = $calendarView ?? 'livewire-calendar::calendar';
        $this->dayView       = $dayView ?? 'livewire-calendar::day';
        $this->eventView     = $eventView ?? 'components.admin.calendar-event';
        $this->dayOfWeekView = $dayOfWeekView ?? 'livewire-calendar::day-of-week';

        $this->beforeCalendarView = $beforeCalendarView ?? null;
        $this->afterCalendarView  = $afterCalendarView ?? null;
    }
}
