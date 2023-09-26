<?php

namespace App\Livewire\Dashboard;

use App\Helpers\Misc;
use App\Livewire\Dashboard\Sidebar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Settings extends Component
{
    public $weekStart = '';

    protected $messages = [
        'weekStart.required' => 'Please select a day.',
    ];

    public function clearSuccessMessage()
    {
        Sidebar::setSection( 'settings' );
        session()->forget( 'dashboard-message-settings' );
    }

    public function mount()
    {
        $user            = Auth::user();
        $this->weekStart = $user->opt_calendar_start;
    }

    public function render()
    {
        return view( 'livewire.dashboard.settings' );
    }

    public function settings()
    {
        Sidebar::setSection( 'settings' );
        $user      = Auth::user();
        $validator = Validator::make( [
            'weekStart' => $this->weekStart,
        ], [
            'weekStart' => ['required', 'not_in:' . 'false'],
        ] );

        if ( $validator->fails() ) {
            session()->flash( 'dashboard-alert-settings', 'Please fix above errors and try again.' );
            throw new ValidationException( $validator );
        }
        $this->resetErrorBag();

        $data = $validator->validate();

        $user->opt_calendar_start = $data['weekStart'];

        $saved = $user->save();

        if (  ! $saved ) {
            // TODO send automatic email to admin with errors
            return session()->flash( 'dashboard-alert-settings', 'Settings update unsuccessful, please get in touch for help' );
        }

        return session()->flash( 'dashboard-settings-message', 'Settings updated' );
    }
}
