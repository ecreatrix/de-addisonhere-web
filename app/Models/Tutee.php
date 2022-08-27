<?php

namespace App\Models;

use App\Models\Admin;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutee extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
    ];

    public function messages() {
        return $this->belongsToMany( Tutor::class, 'messages' )->withPivot( 'id', 'tags', 'replied', 'description' )->with( ['user:id,firstName,lastName'] );
    }

    public function tutors() {
        return $this->belongsToMany( Tutor::class, 'lessons' )->withPivot( 'id', 'cost', 'timeslot', 'status', 'description' )->with( ['user:id,firstName,lastName'] );
    }

    public function user() {
        return $this->belongsTo( User::class, 'user_id', 'id' );
    }
}
