<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Athlete extends Model
{
    use HasFactory;

    protected $table = 'athletes'; 
    
    // Matikan auto-increment jika Anda ingin ID murni dari CSV (Opsional tapi disarankan)
    // public $incrementing = false; 

    protected $fillable = [
        'name',
        'birth_date',
        'gender',
        'specialist',
        'place_of_birth',
        'club_id',
        'institution_id',
        'external_id',
    ];

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    public function institutions()
    {
        return $this->belongsToMany(
            Institution::class,
            'institution_athlete'
        )->withTimestamps();
    }
}