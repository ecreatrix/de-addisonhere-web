<?php

namespace App\Http\Livewire\Dashboard;

use Livewire\Component;

class Overview extends Component {
    public function render() {
        return view( 'livewire.dashboard.overview' );

        if ( \Auth::user()->is_tutor() ) {
            return view( 'livewire.dashboard-tutor' );
        } else {
            return view( 'livewire.dashboard-tutee' );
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
