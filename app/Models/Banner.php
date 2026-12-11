<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'image',
        'video_file',
        'link_url',
        'position',
        'badge_label',
        'description',
        'button_text',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return asset('storage/' . ltrim($this->image, '/'));
    }

    public function getVideoUrlAttribute(): ?string
    {
        if (empty($this->video_file)) {
            return null;
        }
        if (str_starts_with($this->video_file, 'http://') || str_starts_with($this->video_file, 'https://')) {
            return $this->video_file;
        }

        return asset('storage/' . ltrim($this->video_file, '/'));
    }
}
