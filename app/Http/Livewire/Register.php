<?php

namespace App\Http\Livewire;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Component;

class Register extends Component {
    public $email, $password, $confirmPassword, $firstName, $lastName, $phone, $address, $city, $province, $postalCode, $username, $terms;

    protected $messages = [
        'firstName.required'       => 'Please enter your first name.',
        'lastName.required'        => 'Please enter your last name.',

        'email.required'           => 'Please enter your email.',
        'email.unique'             => 'This email is in use.',

        'phone.required'           => 'Please enter your phone number.',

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

    public function register() {
        $this->registerForm = ! $this->registerForm;
    }

    public function render() {
        //clock( $this );

        return view( 'livewire.register' );
        //return view( 'auth.sign-up', ['message' => $this->message] );
    }

    public function store() {
        $data = $this->validate( [
            'firstName'       => 'required|string',
            'lastName'        => 'required|string',

            'phone'           => 'required|digits:10',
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

        $user = \App\Models\User::create( $user_info );
        clock( $user );

        if ( $user ) {
            session()->flash( 'message', 'Registration successful.' );
        } else {
            session()->flash( 'message', 'Registration unsuccessful, please get in touch for help.' );
        }
    }

    private function resetInputFields() {
        $this->name     = '';
        $this->email    = '';
        $this->password = '';
    }
}
