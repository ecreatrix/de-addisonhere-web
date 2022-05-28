<?php

namespace App\Http\Livewire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component {
    public $password, $username, $remember;

    protected $messages = [
        'username.required' => 'Please enter your username.',
        'password.required' => 'Please enter your password.',
    ];

    public function render() {
        if ( ! Auth::check() ) {
            //clock( $this );

            return view( 'livewire.log-in' );
            //return view( 'auth.sign-up', ['message' => $this->message] );
        } else {
            return view( 'auth.dashboard' );
        }
    }

    public function store( Request $request ) {
        $credentials = $this->validate( [
            'username' => 'required',
            'password' => 'required',
        ] );

        $attempt = Auth::attempt( $credentials );
        //session()->flush();
        if ( $attempt ) {
            clock( $credentials );
            $request->session()->regenerate();

            return redirect()->intended( 'dashboard' );
        }

        session()->flash( 'alert', 'Login unsuccessful, these credentials do not match our records.' );
        $this->resetInputFields();
    }

    private function resetInputFields() {
        $this->username = '';
        $this->password = '';
    }
}
