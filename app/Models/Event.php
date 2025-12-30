<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'name',
        'slug',
        'location',
        'start_date',
        'end_date',
        'category_id',
        'organizer_id',
        'status',
        'description',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
    ];

    // Relasi ke Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke Admin (Organizer)
    public function organizer()
    {
        return $this->belongsTo(Admin::class, 'organizer_id');
    }
}