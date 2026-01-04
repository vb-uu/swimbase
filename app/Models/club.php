<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Club extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'clubs';

    protected $fillable = [
        'name',        
        'province',     
        'city',         
        'address',      
        'phone',        
        'email',       
        'password',
        'logo_url',
        'banner_url',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi: Satu Club memiliki banyak Athlete.
     * tambahkoneksi ke model Athlete jadi nyambung.
     */
    public function athletes()
    {
        return $this->hasMany(Athlete::class);
    }
}