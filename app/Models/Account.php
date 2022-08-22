<?php

namespace App\Models;

use App\Models\Tutee;
use App\Models\Tutor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Account extends Pivot {
    use HasFactory;

    public $table = "accounts";

    protected $fillable = [
        'tutor_id',
        'tutee_id',
        'cost',
        'date',
        'status',
    ];

    public function tutee() {
        return $this->belongsTo( Tutee::class, 'tutee_id', 'id' );
    }

    public function tutor() {
        return $this->belongsTo( Tutor::class, 'tutor_id', 'id' );
    }
}
