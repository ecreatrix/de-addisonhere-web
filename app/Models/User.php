<?php

namespace App\Models;

use App\Models\Admin;
use App\Models\Lesson;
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

    public function admin() {
        return $this->hasOne( Admin::class );
    }

    public function full_name() {
        return $this->firstName . ' ' . $this->lastName;
    }

    public function is_admin() {
        return $this->admin()->exists();
    }

    public function is_tutee() {
        return $this->tutee()->exists();
    }

    public function is_tutor() {
        return $this->tutor()->exists();
    }

    public function lessons() {
        if ( $this->is_admin() ) {
            return Lesson::all();
        } else if ( $this->is_tutor() ) {
            return $this->tutor->tutees;
        } else if ( $this->is_tutee() ) {
            return $this->tutee->tutors;
        }
    }

    public function messages() {
        if ( $this->is_admin() ) {
            return Message::all();
        } else if ( $this->is_tutor() ) {
            return $this->tutor->messages;
        } else if ( $this->is_tutee() ) {
            return $this->tutee->messages;
        }
    }

    public function tutee() {
        return $this->hasOne( Tutee::class );
    }

    public function tutor() {
        return $this->hasOne( Tutor::class );
    }
}
