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
        $folder = match ($type) {
            'video' => 'news-videos',
            'attachment' => 'news-attachments',
            default => 'news-content-images',
        };

        $safeName = now()->format('YmdHis') . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($folder, $safeName, 'public');

        return response()->json([
            'ok' => true,
            'url' => asset('storage/' . $path),
            'name' => $file->getClientOriginalName(),
            'type' => $type,
        ]);
    }
}
