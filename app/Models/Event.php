<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
        'date',
        'organizer_id',
    ];

    protected $dates = ['date'];

    protected $casts = [
        'date' => 'datetime',
    ];


    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }
}


