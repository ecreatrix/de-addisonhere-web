<?php

namespace App\Http\Livewire\Dashboard;

use Livewire\Component;

class Overview extends Component {
    public function mount() {
        //session()->flush();
        $sessions = ['profile', 'password', 'settings', 'lessons', 'messages', 'assessment', 'calendar'];
        foreach ( $sessions as $session ) {
            session()->forget( 'dashboard-updated-' . $session );
            session()->forget( 'dashboard-message-' . $session );
            session()->forget( 'dashboard-alert-' . $session );
        }
    }

    public function render() {
        //session()->flush();
        return view( 'livewire.dashboard.overview' );

        if ( \Auth::user()->is_tutor() ) {
            return view( 'livewire.dashboard-tutor' );
        } else {
            return view( 'livewire.dashboard-tutee' );
        }
    }

    public static function section_to_show() {
        //clock( session()->all() );
        if ( session()->has( 'dashboard-updated-profile' ) || session()->has( 'dashboard-message-profile' ) || session()->has( 'dashboard-alert-profile' ) ||
            session()->has( 'dashboard-updated-password' ) || session()->has( 'dashboard-message-password' ) || session()->has( 'dashboard-alert-password' ) ) {
            return 'profile';
        } else if ( session()->has( 'dashboard-updated-settings' ) || session()->has( 'dashboard-message-settings' ) || session()->has( 'dashboard-alert-settings' ) ) {
            return 'settings';
        } else if ( session()->has( 'dashboard-updated-lessons' ) || session()->has( 'dashboard-message-lessons' ) || session()->has( 'dashboard-alert-lessons' ) ) {
            return 'lessons';
        } else if ( session()->has( 'dashboard-updated-messages' ) || session()->has( 'dashboard-message-messages' ) || session()->has( 'dashboard-alert-messages' ) ) {
            return 'messages';
        } else if ( session()->has( 'assessment-updated' ) || session()->has( 'assessment-message' ) || session()->has( 'assessment-alert' ) || session()->has( 'dashboard-updated-assessment' ) || session()->has( 'dashboard-message-assessment' ) || session()->has( 'dashboard-alert-assessment' ) ) {
            return 'assessment';
        } else if ( session()->has( 'updated-calendar' ) || session()->has( 'message-calendar' ) || session()->has( 'alert-calendar' ) || session()->has( 'dashboard-updated-calendar' ) || session()->has( 'dashboard-message-calendar' ) || session()->has( 'dashboard-alert-calendar' ) ) {
            //else if ( session()->has( 'dashboard-updated-calendar' ) || session()->has( 'dashboard-message-calendar' ) || session()->has( 'dashboard-alert-calendar' ) ) {
            return 'calendar';
        } else {
            //return 'messages';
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
