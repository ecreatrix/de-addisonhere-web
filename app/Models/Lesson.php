<?php

namespace App\Models;

use App\Models\Admin;
use App\Models\Tutee;
use App\Models\Tutor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Facades\Auth;

class Lesson extends Pivot {
    use HasFactory;

    public $table = "lessons";

    protected $fillable = [
        'tutor_id',
        'tutee_id',
        'cost',
        'date',
        'status', // Potential statuses: booked, payment-pending, no-payment, payment-received
    ];

    public function admin() {
        return $this->belongsTo( Admin::class, 'admin_id', 'id' );
    }

    public function lesson_user() {
        $user  = Auth::user();
        $tutor = $this->tutor;
        $tutee = $this->tutee;

        if ( $user->is_tutor() ) {
            return $tutee->user;
        } else if ( $user->is_tutee() ) {
            return $tutor->user;
        }

        return $user;
        //return false;
    }

    public function status() {
        if ( "0" === $this->status ) {
            return 'booked';
        } else if ( "1" === $this->status ) {
            return 'no-payment';
        } else if ( "2" === $this->status ) {
            return 'payment-pending';
        } else if ( "3" === $this->status ) {
            return 'payment-received';
        }

        return false;
    }

    public function tutee() {
        return $this->belongsTo( Tutee::class, 'tutee_id', 'id' );
    }

    public function tutor() {
        return $this->belongsTo( Tutor::class, 'tutor_id', 'id' );
    }
}