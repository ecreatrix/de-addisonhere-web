<?php

namespace App\Http\Controllers;

use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class CustomAuthController extends Controller {
    public function create( array $data ) {
        return User::create( [
            'first_name'  => $data['first_name'],
            'last_name'   => $data['last_name'],

            'mobile'      => $data['mobile'],
            'email'       => $data['email'],

            'address'     => $data['address'],
            'city'        => $data['city'],
            'province'    => $data['province'],
            'postal_code' => $data['postal_code'],

            'username'    => $data['username'],
            'password'    => Hash::make( $data['password'] ),
        ] );
    }

    public function customLogin( Request $request ) {
        $request->validate( [
            'username' => 'required',
            'password' => 'required',
        ] );
        clock( $request );

        $credentials = $request->only( 'username', 'password' );
        clock( $credentials );
        clock( \Auth::check() );
        if ( Auth::attempt( $credentials ) ) {
            return redirect()->intended( 'dashboard' )->withSuccess( 'Signed in' );
        }

        return redirect( 'log-in' )->withAlert( 'Login details are not valid' );
    }

    public function customRegistration( Request $request ) {
        clock( 'customRegistration' );
        clock( $request );
        $request->validate( [
            'first_name'  => 'required',
            'last_name'   => 'required',

            'mobile'      => 'required',
            'email'       => 'required|email|unique:users',

            'address'     => 'required',
            'city'        => 'required',
            'province'    => 'required',
            'postal_code' => 'required',

            'username'    => 'required',
            'password'    => 'required|min:6',
        ] );

        $data  = $request->all();
        $check = $this->create( $data );
        clock( $check );

        return redirect( 'dashboard' )->withSuccess( 'have signed-in' );
    }

    public function dashboard() {
        if ( Auth::check() ) {
            return view( 'auth.dashboard' );
        }

        return redirect( 'log-in' )->withAlert( 'are not allowed to access' );
    }

    public function index() {
        return view( 'auth.log-in' );
    }

    public function registration() {
        return view( 'auth.register' );
    }

    public function signOut() {
        Session::flush();
        Auth::logout();

        return Redirect( 'login' );
    }
}