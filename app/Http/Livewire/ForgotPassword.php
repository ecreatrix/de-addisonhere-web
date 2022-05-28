<?php

namespace App\Http\Livewire;

use App\Mail\SendForgotPassword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Livewire\Component;

class ForgotPassword extends Component {
    public $email;

    protected $messages = [
        'email.required' => 'Please enter your email.',
        'email.email'    => 'Invalid email.',
    ];

    public function render() {
        clock( config( 'mail' ) );
        return view( 'livewire.forgot-password' );
    }

    public function store( Request $request ) {
        $credentials = $this->validate( [
            'email' => ['required', 'email'],
        ] );

        $user = User::where( 'email', $this->email )->first();
        //session()->flush();
        if ( $user ) {
            $name = $user->firstName . ' ' . $user->lastName;
            //clock( $name . ' ' . $this->email );
            $request->session()->regenerate();
            $token = Password::createToken( $user );
            $link  = url( $token );

            $send = Mail::to( 'setarei@gmail.com' )->send( new SendForgotPassword( $name, $link ) );

            session()->flash( 'message', 'We have sent a password reset link to your email address, if you need further help, feel free to <a class="text-red" href="/contact-us">get in touch</a>.' );

            //return Password::RESET_LINK_SENT == $status
            //? back()->with( 'status', __( $status ) )
            //: back()->withInput( $request->only( 'email' ) )->withErrors( ['email' => __( $status )] );

        }

        session()->flash( 'alert', 'This email does not match our records. Would you like to <a class="text-red" href="/sign-up">Sign Up</a> instead?' );
    }
}
