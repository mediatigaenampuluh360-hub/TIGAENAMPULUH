<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'video_file',
        'duration',
        'thumbnail',
        'views_count',
    ];
}
