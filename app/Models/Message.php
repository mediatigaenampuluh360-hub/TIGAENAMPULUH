<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'rating',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'rating' => 'integer',
    ];
}
