<?php

namespace App\Models;

use App\Models\Admin;
use App\Models\Tutee;
use App\Models\Tutor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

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

    public function tutee() {
        return $this->belongsTo( Tutee::class, 'tutee_id', 'id' );
    }

    public function tutor() {
        return $this->belongsTo( Tutor::class, 'tutor_id', 'id' );
    }
}