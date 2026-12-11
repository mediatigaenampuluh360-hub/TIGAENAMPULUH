<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminEditorUploadController extends Controller
{
    public function upload(Request $request): JsonResponse
    {
        $type = $request->input('type', 'image');

        $rules = match ($type) {
            'video' => ['required', 'file', 'max:1048576', 'extensions:mp4,mov,avi,mkv,webm,ogg'],
            'attachment' => ['required', 'file', 'max:102400'],
            default => ['required', 'image', 'max:20480'],
        };

        $request->validate(['file' => $rules]);

        $file = $request->file('file');
        $ext = strtolower((string) $file->getClientOriginalExtension());
        $mime = strtolower((string) $file->getMimeType());

        $resolvedType = $type;
        if ($type === 'attachment') {
            if (str_starts_with($mime, 'image/') || in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'bmp'], true)) {
                $resolvedType = 'image';
            } elseif (str_starts_with($mime, 'video/') || in_array($ext, ['mp4', 'mov', 'avi', 'mkv', 'webm', 'ogg'], true)) {
                $resolvedType = 'video';
            }
        }

        $folder = match ($resolvedType) {
            'video' => 'news-videos',
            'image' => 'news-content-images',
            default => 'news-attachments',
        };

        $safeName = now()->format('YmdHis') . '_' . Str::random(8) . '.' . $ext;
        $path = $file->storeAs($folder, $safeName, 'public');

        return response()->json([
            'ok' => true,
            'url' => '/storage/' . $path,
            'name' => $file->getClientOriginalName(),
            'type' => $resolvedType,
        ]);
    }
}
