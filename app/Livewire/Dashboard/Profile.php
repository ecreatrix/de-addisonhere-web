<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules as Rules;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Profile extends Component
{
    public $firstName, $lastName, $phone, $email, $address, $city, $province, $postalCode, $currentPassword, $newPassword, $confirmPassword;

    protected $messages = [
        'firstName.required'       => 'Please enter your first name.',
        'lastName.required'        => 'Please enter your last name.',

        'email.required'           => 'Please enter your email.',
        'email.unique'             => 'This email is in use.',

        'phone.required'           => 'Please enter your phone number.',
        'phone.digits'             => 'Please enter a valid phone number.',

        'address.required'         => 'Please enter your street address.',
        'city.required'            => 'Please enter your city/town.',
        'province.required'        => 'Please enter your province.',
        'postalCode.required'      => 'Please enter your postal code.',

        'currentPassword.required' => 'Please enter a password.',
        'newPassword.required'     => 'Please enter a password.',
        'confirmPassword.required' => 'Please confirm your password.',
        'confirmPassword.same'     => 'Your new password and the password confirmation fields must match.',
    ];

    protected $rules = [
        'firstName' => 'required',
    ];

    public function mount()
    {
        $user            = Auth::user();
        $this->firstName = $user->firstName;
        $this->lastName  = $user->lastName;

        $this->phone = $user->phone;
        $this->email = $user->email;

        $this->address    = $user->address;
        $this->city       = $user->city;
        $this->province   = $user->province;
        $this->postalCode = $user->postalCode;
    }

    public function password()
    {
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

    public function profile()
    {
        $user        = Auth::user();
        $credentials = $this->validate();
        clock( $credentials );
        return;
        $validator = Validator::make( [
            'firstName'  => $this->firstName,
            'lastName'   => $this->lastName,

            'phone'      => $this->phone,
            'email'      => $this->email,

            'address'    => $this->address,
            'city'       => $this->city,
            'province'   => $this->province,
            'postalCode' => $this->postalCode,
        ], [
            'firstName'  => 'required|string',
            'lastName'   => 'required|string',

            'phone'      => 'required|digits_between:10,11',
            'email'      => 'required|email|unique:users,email,' . $user->id . ',id',

            'address'    => 'required',
            'city'       => 'required',
            'province'   => 'required',
            'postalCode' => 'required',
        ] );

        clock( $validator->errors() );
        clock( $this->messages );
        if ( $validator->fails() ) {
            session()->flash( 'dashboard-alert-profile', 'Please fix above errors and try again.' );
            throw new ValidationException( $validator );
        }

        $this->resetErrorBag();

        $data = $validator->validate();

        $user_info = [
            'firstName'  => $data['firstName'],
            'lastName'   => $data['lastName'],

            'phone'      => $data['phone'],
            'email'      => $data['email'],

            'address'    => $data['address'],
            'city'       => $data['city'],
            'province'   => $data['province'],
            'postalCode' => $data['postalCode'],
        ];

        $user->firstName  = $user_info['firstName'];
        $user->lastName   = $user_info['lastName'];
        $user->phone      = $user_info['phone'];
        $user->email      = $user_info['email'];
        $user->address    = $user_info['address'];
        $user->city       = $user_info['city'];
        $user->province   = $user_info['province'];
        $user->postalCode = $user_info['postalCode'];

        $saved = $user->save();

        if (  ! $saved ) {
            // TODO send automatic email to admin with errors
            return session()->flash( 'dashboard-alert-profile', 'Profile update unsuccessful, please get in touch for help' );
        }

        return session()->flash( 'dashboard-message-profile', 'Profile updated' );
    }

    public function render()
    {
        return view( 'livewire.dashboard.profile' );
    }
}
