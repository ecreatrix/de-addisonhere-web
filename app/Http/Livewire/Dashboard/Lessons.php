<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\Admin;
use App\Models\Lesson;
use App\Models\Tutee;
use App\Models\Tutor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class Lessons extends Component {
    public $total_sets_by_date, $set_by_date = 0, $previous_by_date = false, $next_by_date = false, $lessons_by_date = [],
    $total_sets_by_status, $set_by_status    = 1, $previous_by_status    = false, $next_by_status    = false, $lessons_by_status    = [];

    public function mount() {
        $user          = Auth::user();
        $lessons_array = $user->lessons();

        // Figure out how to group/sort using eloquent
        $i             = 1;
        $set_by_date   = '';
        $set_by_status = '';

        $set_no_by_date   = 0;
        $set_no_by_status = 0;

        $previous_id     = '';
        $previous_date   = '';
        $previous_status = '';

        foreach ( $lessons_array as $lesson ) {
            $i++;
            $id            = $lesson['user_id'];
            $date          = $lesson->pivot->timeslot;
            $status        = $lesson->pivot->status;
            $current_month = date( 'm, Y', strtotime( $date ) );
            $lesson_array  = $lesson->toArray();

            if ( $previous_date !== $current_month ) {
                //New month
                $set_no_by_date++;
                $set_by_date = (int) date( 'Ym', strtotime( $date ) );

                $previous_date = $current_month;

                $this->lessons_by_date[$set_by_date]['timeslot']           = date( 'F, Y', strtotime( $date ) );
                $this->lessons_by_date[$set_by_date]['users'][$id]['name'] = $lesson->user->full_name();
            }

            //clock( $previous_status . ' ' . $status );
            //if ( $previous_status !== $status ) {
            //$previous_status = $status;
            //$set_no_by_status++;
            //$set_by_status = $status;

            $this->lessons_by_status[$status]['camel'] = Str::camel( $status );
            $this->lessons_by_status[$status]['slug']  = $status;
            $this->lessons_by_status[$status]['name']  = Str::replace( '-', ' ', Str::title( $status ) );
            //}

            if ( $previous_id !== $id ) {
                //New user
                $previous_id = $id;
                $i           = 1;

                $this->lessons_by_date[$set_by_date]['users'][$id]['name'] = $lesson->user->full_name();
            }

            $this->lessons_by_date[$set_by_date]['users'][$id]['items'][strtotime( $date )] = [
                'i'    => $i,
                'info' => $lesson_array,
            ];

            $this->lessons_by_status[$status]['users'][$id]['name']    = $lesson->user->full_name();
            $this->lessons_by_status[$status]['users'][$id]['items'][] = $lesson_array;
        }

        krsort( $this->lessons_by_date );
        $this->lessons_by_date = array_values( $this->lessons_by_date );

        //clock( $this->lessons_by_status );
        //ksort( $this->lessons_by_status );
        //clock( $this->lessons_by_status );

        $this->total_sets_by_date   = $set_no_by_date;
        $this->total_sets_by_status = $set_no_by_status;
    }

    public function nextSetByDate( $next ) {
        if ( $next <= $this->total_sets_by_date ) {
            $this->set_by_date = $next;
            //clock( 'next: ' . $this->set_by_date );

            $this->previous_by_date = $this->set_by_date - 1;
            $this->next_by_date     = $this->set_by_date + 1;
        }
    }

    public function nextSetByStatus( $next ) {
        if ( $next <= $this->total_sets_by_status ) {
            $this->set_by_status = $next;
            //clock( 'next: ' . $this->set_by_date );

            $this->previous_by_date = $this->set_by_date - 1;
            $this->next_by_date     = $this->set_by_date + 1;
        }
    }

    public function previousSetByDate( $previous ) {
        if ( $previous > 0 ) {
            $this->set_by_date = $previous;

            $this->previous_by_date = $this->set_by_date - 1;
            $this->next_by_date     = $this->set_by_date + 1;
        }
    }

    public function previousSetByStatus( $previous ) {
        if ( $previous > 0 ) {
            $this->set_by_status = $previous;

            $this->previous_by_date = $this->set_by_date - 1;
            $this->next_by_date     = $this->set_by_date + 1;
        }
    }

    public function render() {
        //clock( $this->lessons_by_date );
        //Lesson::create( ['tutor_id' => 1, 'tutee_id' => 1, 'cost' => '100', 'timeslot' => date( 'Y-m-d H:i:s', strtotime( date() ) ), 'status' => 'pending'] );

        return view( 'livewire.dashboard.lessons' );
    }
}
