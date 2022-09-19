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

        //clock( $lessons_array );
        foreach ( $lessons_array as $lesson ) {
            $i++;
            $date     = $lesson->timeslot;
            $date_key = strtotime( $date );

            $status     = $lesson->is_approved() ? $lesson->status : 'request pending';
            $status_key = 1;
            if ( 'booked' === $status ) {
                $status_key = 2;
            } else if ( 'no-payment' === $status ) {
                $status_key = 3;
            } else if ( 'payment-pending' === $status ) {
                $status_key = 4;
            } else if ( 'payment-received' === $status ) {
                $status_key = 5;
            }

            $current_month = date( 'm, Y', strtotime( $date ) );
            $lesson_array  = $lesson->toArray();

            $lesson_user = $lesson->lesson_user();

            $user_id   = $lesson_user->id;
            $user_name = $lesson_user->full_name();

            if ( $previous_date !== $current_month ) {
                //New month
                $set_no_by_date++;
                $month_key = (int) date( 'Ym', strtotime( $date ) );

                $previous_date = $current_month;

                $this->lessons_by_date[$month_key]['timeslot']                = date( 'F, Y', strtotime( $date ) );
                $this->lessons_by_date[$month_key]['users'][$user_id]['name'] = $lesson_user->full_name();
            }

            //clock( $previous_status . ' ' . $status );
            //if ( $previous_status !== $status ) {
            //$previous_status = $status;
            //$set_no_by_status++;
            //$set_by_status = $status;

            $this->lessons_by_status[$status_key]['camel'] = Str::camel( $status );
            $this->lessons_by_status[$status_key]['slug']  = $status;
            $this->lessons_by_status[$status_key]['name']  = Str::replace( '-', ' ', Str::title( $status ) );
            //}

            if ( $previous_id !== $user_id ) {
                //New user
                $previous_id = $user_id;
                $i           = 1;

                $this->lessons_by_date[$month_key]['users'][$user_id]['name'] = $lesson_user->full_name();
            }

            $lesson_array['status'] = $status;

            $this->lessons_by_date[$month_key]['users'][$user_id]['items'][$date_key] = [
                'i'    => $i,
                'info' => $lesson_array,
            ];

            $this->lessons_by_status[$status_key]['users'][$user_id]['name']             = $lesson_user->full_name();
            $this->lessons_by_status[$status_key]['users'][$user_id]['items'][$date_key] = $lesson_array;
        }

        ksort( $this->lessons_by_date );
        $this->lessons_by_date = array_values( $this->lessons_by_date );

        ksort( $this->lessons_by_status );
        //clock( $this->lessons_by_status );

        $this->total_sets_by_date   = $set_no_by_date;
        $this->total_sets_by_status = $set_no_by_status;
    }

    public function nextSetByDate( $next ) {
        if ( $next <= $this->total_sets_by_date ) {
            $this->set_by_date = $next;

            $this->previous_by_date = $this->set_by_date - 1;
            $this->next_by_date     = $this->set_by_date + 1;

        }
        //return session()->flash( 'dashboard-updated-lessons', false );
    }

    public function nextSetByStatus( $next ) {
        if ( $next <= $this->total_sets_by_status ) {
            $this->set_by_status = $next;

            $this->previous_by_date = $this->set_by_date - 1;
            $this->next_by_date     = $this->set_by_date + 1;
        }
        //return session()->flash( 'dashboard-updated-lessons', false );
    }

    public function previousSetByDate( $previous ) {
        if ( $previous >= 0 ) {
            $this->set_by_date = $previous;

            $this->previous_by_date = $this->set_by_date - 1;
            $this->next_by_date     = $this->set_by_date + 1;
        }

        //clock( $previous . ' ' . $this->set_by_date );
        //return session()->flash( 'dashboard-updated-lessons', false );
    }

    public function previousSetByStatus( $previous ) {
        if ( $previous >= 0 ) {
            $this->set_by_status = $previous;

            $this->previous_by_date = $this->set_by_date - 1;
            $this->next_by_date     = $this->set_by_date + 1;
        }
        //return session()->flash( 'dashboard-updated-lessons', false );
    }

    public function render() {
        //clock( $this->lessons_by_date );
        //Lesson::create( ['tutor_id' => 1, 'tutee_id' => 1, 'cost' => '100', 'timeslot' => date( 'Y-m-d H:i:s', strtotime( date() ) ), 'status' => 'pending'] );

        return view( 'livewire.dashboard.lessons' );
    }
}
