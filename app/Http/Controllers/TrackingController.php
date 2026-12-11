<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TrackingController extends Controller
{
    public function trackClick(Request $request): JsonResponse
    {
        try {
            if (Schema::hasTable('visits')) {
                $path = mb_substr((string) $request->input('path', '/'), 0, 250);
                $label = mb_substr((string) $request->input('label', 'Klik Menu Website'), 0, 250);

                Visit::create([
                    'path' => $path ?: '/',
                    'page_title' => $label ?: 'Klik Menu Website',
                    'ip_address' => $request->ip(),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
                    'visited_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // Silently ignore to avoid impacting frontend UX
        }

        return response()->json(['ok' => true]);
    }
}
