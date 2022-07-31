<?php

namespace App\Models;

use App\Models\Tutee;
use App\Models\Tutor;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'firstName',
        'lastName',
        'phone',
        'address',
        'city',
        'province',
        'postalCode',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function full_name() {
        return $this->firstName . ' ' . $this->lastName;
    }

    public function is_tutee() {
        return null != $this->tutee;
    }

    public function is_tutor() {
        clock( $this->tutor() );
        return null != $this->tutor;
    }

    public function tutee() {
        return $this->hasOne( Tutee::class );
    }

    public function tutor() {
        return $this->hasOne( Tutor::class );
    }
}
