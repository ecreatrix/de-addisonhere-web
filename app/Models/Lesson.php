<?php

namespace App\Models;

use App\Models\Admin;
use App\Models\LessonRequest;
use App\Models\Tutee;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Lesson extends Model {
    use HasFactory;

    public $table = "lessons";

    protected $fillable = [
        'tutor_id',
        'tutee_id',
        'cost',
        'date',
        'description',
        'timeslot',
        'status', // Potential statuses: booked, payment-pending, no-payment, payment-received
    ];

    public function admin() {
        return $this->belongsTo( Admin::class, 'admin_id', 'id' );
    }

    public function is_approved() {
        $lesson_request = LessonRequest::where( 'lesson_id', $this->id )->first();

        return null == $lesson_request || $lesson_request->is_approved();
    }

    public function lesson_user() {
        $user = Auth::user();

        if ( $user->is_tutor() ) {
            return User::where( 'id', $this->tutee_id )->first();
        } else if ( $user->is_tutee() ) {
            return User::where( 'id', $this->tutor_id )->first();
        }

        return false;
    }

    public function tutee() {
        return $this->belongsTo( User::class, 'tutee_id', 'id' );
    }

    public function tutor() {
        return $this->belongsTo( User::class, 'tutor_id', 'id' );
    }
}