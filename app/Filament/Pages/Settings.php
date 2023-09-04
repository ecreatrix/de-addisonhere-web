<?php
namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Settings extends Page
{
    public $weekStart = '';

    protected static ?string $navigationGroup = 'Welcome';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.settings';

    public function settings()
    {
        $user      = Auth::user();
        $validator = Validator::make( [
            'weekStart' => $this->weekStart,
        ], [
            'weekStart' => ['required', 'not_in:' . 'false'],
        ] );

        clock( $validator->messages );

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

        return session()->flash( 'dashboard-message-settings', 'Settings updated' );
    }
}
