<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorialProfile extends Model
{
    protected $fillable = [
        'badge_label',
        'hero_title',
        'hero_subtitle',
        'about_title',
        'about_content',
        'vision',
        'mission',
        'editorial_heading',
        'chief_editor_label',
        'chief_editor_name',
        'chief_editor_photo',
        'team_label',
        'team_title',
        'team_regions',
        'office_label',
        'office_address',
        'office_email',
        'office_phone',
        'staff_members',
        'guideline_title',
        'guideline_content',
    ];

    protected $casts = [
        'staff_members' => 'array',
    ];

    public function getMissionListAttribute(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) ($this->mission ?? ''));

        return array_values(array_filter(array_map('trim', $lines ?: [])));
    }
}
