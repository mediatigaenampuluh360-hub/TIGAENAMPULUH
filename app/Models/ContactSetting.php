<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    protected $fillable = [
        'office_name',
        'address',
        'phone',
        'whatsapp',
        'email',
        'instagram',
        'facebook',
        'twitter',
        'youtube',
        'tiktok',
        'about_text',
    ];
}
