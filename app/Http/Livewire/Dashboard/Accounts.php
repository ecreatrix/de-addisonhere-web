<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\Account;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Accounts extends Component {
    public function render() {
        //Account::create( ['tutor_id' => 1, 'tutee_id' => 1, 'cost' => '100', 'date' => date( 'Y-m-d H:i:s', strtotime( date() ) ), 'status' => 'pending'] );

        $user           = Auth::user();
        $accounts_array = $user->accounts();

        // Figure out how to group/sort using eloquent
        $accounts = [];
        foreach ( $accounts_array as $i => $account ) {
            $accounts[$account['user_id']]['name'] = $account->user->full_name();

            $accounts[$account['user_id']]['items'][strtotime( $account->pivot->date )] = [
                'i'    => $i,
                'info' => $account,
            ];
        }
        //clock( $accounts );
        //clock( Account::where( 'tutor_id', 1 )->get() );
        clock( $accounts );

        return view( 'livewire.dashboard.accounts', compact( 'accounts' ) );
    }
}
