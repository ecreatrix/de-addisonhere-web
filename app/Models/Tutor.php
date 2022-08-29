<?php

namespace App\Models;

use App\Models\Admin;
use App\Models\Message;
use App\Models\Tutee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutor extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
    ];

    public function tutees() {
        return $this->belongsToMany( Tutee::class, 'lessons' )->withPivot( 'id', 'cost', 'timeslot', 'status', 'description' )->with( ['user:id,firstName,lastName'] );
    }

    public function user() {
        return $this->belongsTo( User::class, 'user_id', 'id' );

    }
}