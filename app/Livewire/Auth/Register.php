<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Component;

class Register extends Component
{
    public $category, $email, $password, $confirmPassword, $firstName, $lastName, $phone, $address, $city, $province, $postalCode, $username, $terms;

    protected $messages = [
        'category.required'        => 'Please select a category.',

        'firstName.required'       => 'Please enter your first name.',
        'lastName.required'        => 'Please enter your last name.',

        'email.required'           => 'Please enter your email.',
        'email.unique'             => 'This email is in use.',

        'phone.required'           => 'Please enter your phone number.',
        'phone.digits'             => 'Please enter a valid phone number.',

        'username.required'        => 'Please enter a username.',
        'username.unique'          => 'This username is in use.',

        'password.required'        => 'Please enter a password.',
        'confirmPassword.required' => 'Please confirm your password.',
        'confirmPassword.same'     => 'Your password and the password confirmation fields must match.',

        'terms.required'           => 'Please confirm that you agree with our terms and conditions.',

        'address.required'         => 'Please enter your street address.',
        'city.required'            => 'Please enter your city/town.',
        'province.required'        => 'Please enter your province.',
        'postalCode.required'      => 'Please enter your postal code.',
    ];

    public function register()
    {
        $this->registerForm =  ! $this->registerForm;
    }

    public function render()
    {
        //clock( $this );

        return view( 'livewire.auth.register' );
        //return view( 'auth.sign-up', ['message' => $this->message] );
    }

    public function store()
    {
        $data = $this->validate( [
            'category'        => 'required|string',

            'firstName'       => 'required|string',
            'lastName'        => 'required|string',

            'phone'           => 'required|digits_between:10,11',
            'email'           => 'required|email|unique:users',

            'address'         => 'required',
            'city'            => 'required',
            'province'        => 'required',
            'postalCode'      => 'required',

            'terms'           => 'required',

            'username'        => 'required|unique:users',
            'password'        => ['required', Rules\Password::defaults()],
            'confirmPassword' => 'required|same:password',
        ] );

        $user_info = [
            'firstName'  => $data['firstName'],
            'lastName'   => $data['lastName'],

            'phone'      => $data['phone'],
            'email'      => $data['email'],

            'address'    => $data['address'],
            'city'       => $data['city'],
            'province'   => $data['province'],
            'postalCode' => $data['postalCode'],

            'username'   => $data['username'],
            'password'   => Hash::make( $data['password'] ),
        ];

        //clock( $data );

        $user                     = \App\Models\User::create( $user_info );
        $user->set_calendar_start = 'Mon';

        //clock( $user );

        if ( $user ) {
            if ( 'tutor' === $data['category'] ) {
                $submodel = \App\Models\Tutor::create( ['user_id' => $user->id] );
            } else {
                $submodel = \App\Models\Tutee::create( ['user_id' => $user->id] );
            }
            //clock( $submodel );

            session()->flash( 'message', 'Registration successful.' );
        } else {
            session()->flash( 'message', 'Registration unsuccessful, please get in touch for help.' );
        }
    }

    private function resetInputFields()
    {
        $this->name     = '';
        $this->email    = '';
        $this->password = '';
    }
}
