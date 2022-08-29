<?php

namespace App\Http\Livewire\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component {
    public $password, $username, $remember, $referrer;

    protected $messages = [
        'username.required' => 'Please enter your username.',
        'password.required' => 'Please enter your password.',
    ];

    public function mount( Request $request ) {
        //$this->referrer = URL::previous();
    }

    public function render() {
        if ( ! Auth::check() ) {
            //clock( $this );

            return view( 'livewire.auth.log-in' );
            //return view( 'auth.sign-up', ['message' => $this->message] );
        } else {
            return view( 'pages.dashboard' );
        }
    }

    public function store( Request $request ) {
        $credentials = $this->validate( [
            'username' => 'required',
            'password' => 'required',
        ] );

        $attempt = Auth::attempt( $credentials, $this->remember );
        clock( $attempt );
        //session()->flush();
        if ( $attempt ) {
            $request->session()->regenerate();

            return redirect()->intended( 'pages.dashboard' );
        }

        session()->flash( 'alert', 'Login unsuccessful, these credentials do not match our records.' );
        $this->resetInputFields();
    }

    private function resetInputFields() {
        $this->username = '';
        $this->password = '';
    }
}
