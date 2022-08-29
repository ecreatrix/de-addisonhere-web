<?php

namespace App\Http\Livewire\Dashboard;

use Livewire\Component;

class Overview extends Component {
    public function render() {
        session()->flush();
        return view( 'livewire.dashboard.overview' );

        if ( \Auth::user()->is_tutor() ) {
            return view( 'livewire.dashboard-tutor' );
        } else {
            return view( 'livewire.dashboard-tutee' );
        }
    }

    public static function section_to_show() {
        if ( session()->has( 'updated-profile' ) || session()->has( 'message-profile' ) || session()->has( 'message-profile' ) ||
            session()->has( 'updated-password' ) || session()->has( 'alert-password' ) || session()->has( 'alert-password' ) ) {
            return 'profile';
        } else if ( session()->has( 'updated-lessons' ) || session()->has( 'message-lessons' ) || session()->has( 'alert-lessons' ) ) {
            return 'lessons';
        } else if ( session()->has( 'updated-calendar' ) || session()->has( 'message-calendar' ) || session()->has( 'alert-calendar' ) ) {
            return 'calendar';
        } else if ( session()->has( 'updated-messages' ) || session()->has( 'message-messages' ) || session()->has( 'alert-messages' ) ) {
            return 'messages';
        } else {
            //return 'calendar';
            return 'overview';
        }
    }

    public function tutor_menu_items() {
        return [
            'Overview'   => 'overview',
            'Clock In'   => 'clock-in',
            'Calendar'   => 'calendar',
            'Tutee List' => 'tutees',
            'Messages'   => 'messages',
        ];
    }
}
