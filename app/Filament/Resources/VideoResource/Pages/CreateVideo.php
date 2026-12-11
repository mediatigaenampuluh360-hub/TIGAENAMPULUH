<?php

namespace App\Filament\Resources\VideoResource\Pages;

use App\Filament\Resources\VideoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateVideo extends CreateRecord
{
    protected static string $resource = VideoResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['video_file']) && empty($data['manual_video_file'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'video_file' => 'Harap unggah berkas video atau isi nama berkas secara manual.',
                'manual_video_file' => 'Harap unggah berkas video atau isi nama berkas secara manual.',
            ]);
        }

        if (empty($data['video_file']) && !empty($data['manual_video_file'])) {
            $data['video_file'] = 'videos/' . ltrim($data['manual_video_file'], '/\\');
        }
        unset($data['manual_video_file']);
        return $data;
    }
}
