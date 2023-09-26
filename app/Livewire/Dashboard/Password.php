<?php

namespace App\Livewire\Dashboard;

use App\Helpers\Misc;
use App\Livewire\Dashboard\Sidebar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules as Rules;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Password extends Component
{
    public $firstName, $lastName, $phone, $email, $address, $city, $province, $postalCode, $currentPassword, $newPassword, $confirmPassword;

    public function clearSuccessMessage()
    {
        Sidebar::setSection( 'password' );
        session()->forget( 'dashboard-message-password' );
    }

    public function password()
    {
        Sidebar::setSection( 'password' );
        $user = Auth::user();

        $validator = Validator::make( [
            'currentPassword' => $this->currentPassword,
            'newPassword'     => $this->newPassword,
            'confirmPassword' => $this->confirmPassword,
        ], [
            'currentPassword' => ['required', function ( $attribute, $value, $fail ) use ( $user ) {
                if (  ! \Hash::check( $value, $user->password ) ) {
                    return $fail( __( 'The current password is incorrect.' ) );
                }
            }],
            'newPassword'     => ['required', Rules\Password::defaults()],
            'confirmPassword' => 'required|same:newPassword',
        ], [
            'required' => [
                'currentPassword' => 'Please enter your current password.',
                'newPassword'     => 'Please enter a new password.',
                'confirmPassword' => 'Please confirm your password.',
            ],
            'same'     => [
                'confirmPassword' => 'Your new password and the password confirmation fields must match.',
            ],
        ] );
        if ( $validator->fails() ) {
            session()->flash( 'dashboard-alert-password', 'Please fix above errors and try again' );
            throw new ValidationException( $validator );
        }
        $this->resetErrorBag();

        $data = $validator->validate();

        $user->password = \Hash::make( $data['newPassword'] );

        $saved = $user->save();

        if (  ! $saved ) {
            // TODO send automatic email to admin with errors
            return session()->flash( 'dashboard-alert-password', 'Password update unsuccessful, please get in touch for help' );
        }

        return session()->flash( 'dashboard-message-password', 'Password updated' );
    }

    public function render()
    {
        return view( 'livewire.dashboard.password' );
    }
}
