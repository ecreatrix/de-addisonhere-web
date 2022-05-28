<?php

namespace App\Http\Livewire;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Login extends Component {
    public $password, $username;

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

    public function store() {
        $credentials = $this->validate( [
            'username' => 'required',
            'password' => 'required',
        ] );

        $attempt = Auth::attempt( $credentials );
        session()->flash( 'alert', false );
        if ( $attempt ) {
            clock( $credentials );
            $request->session()->regenerate();

            return redirect()->intended( 'dashboard' );
        } else {
            session()->flash( 'alert', 'Login unsuccessful, please check your username and password to make sure they are correct.' );
            $this->resetInputFields();
        }
    }

    private function resetInputFields() {
        $this->username = '';
        $this->password = '';
    }
}
