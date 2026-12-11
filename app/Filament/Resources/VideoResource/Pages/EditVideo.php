<?php

namespace App\Filament\Resources\VideoResource\Pages;

use App\Filament\Resources\VideoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVideo extends EditRecord
{
    protected static string $resource = VideoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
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

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (!empty($data['video_file'])) {
            // Strip the 'videos/' prefix if it's there
            $filename = basename($data['video_file']);
            // Check if it was uploaded normally or placed manually
            if ($data['video_file'] === 'videos/' . $filename) {
                $data['manual_video_file'] = $filename;
            } else {
                $data['manual_video_file'] = $data['video_file'];
            }
        }
        return $data;
    }
}
