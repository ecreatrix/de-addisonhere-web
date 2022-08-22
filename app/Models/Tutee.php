<?php

namespace App\Models;

use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutee extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
    ];

    public function tutors() {
        return $this->belongsToMany( Tutor::class, 'accounts' )->with( 'user' );
    }

    public function user() {
        return $this->belongsTo( User::class, 'user_id', 'id' );
    }
}
