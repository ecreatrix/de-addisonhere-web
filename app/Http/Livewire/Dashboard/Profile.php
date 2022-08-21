<?php

namespace App\Http\Livewire\Dashboard;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Profile extends Component {
    public $firstName, $lastName, $phone, $email, $address, $city, $province, $postalCode;

    public function render() {
        $user = Auth::user();
        clock( $user->firstName );
        return view( 'livewire.dashboard.profile' );
    }
}
