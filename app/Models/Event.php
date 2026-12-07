<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'event_date',
        'banner_image',
        'target_volunteers',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'target_volunteers' => 'integer',
        ];
    }
}
