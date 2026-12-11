<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Models\SubscriptionPlan;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));

        $freePlan = SubscriptionPlan::firstOrCreate(
            ['slug' => 'langganan-gratis-360'],
            [
                'name' => 'Langganan Gratis 360°',
                'price' => 0,
                'duration_days' => 365,
                'description' => 'Buletin ringkasan berita pagi gratis TIGAENAMPULUH.ONLINE.',
                'is_active' => true,
            ]
        );

        $existing = Subscriber::where('email', $email)->first();

        if ($existing) {
            if ($existing->status !== 'active') {
                $existing->update([
                    'status' => 'active',
                    'expired_at' => now()->addDays($freePlan->duration_days),
                ]);
            }

            return response()->json([
                'ok' => true,
                'already' => true,
                'message' => 'Email Anda sudah terdaftar di daftar pelanggan TIGAENAMPULUH.ONLINE.',
            ]);
        }

        $localPart = Str::before($email, '@');
        $displayName = Str::title(trim(preg_replace('/[._\-+]+/', ' ', $localPart) ?? 'Pelanggan 360'));

        Subscriber::create([
            'name' => $displayName !== '' ? $displayName : 'Pelanggan 360',
            'email' => $email,
            'subscription_plan_id' => $freePlan->id,
            'status' => 'active',
            'started_at' => now(),
            'expired_at' => now()->addDays($freePlan->duration_days),
        ]);

        try {
            if (Schema::hasTable('visits')) {
                Visit::create([
                    'path' => '/#langganan',
                    'page_title' => 'Langganan Baru: ' . $email,
                    'ip_address' => $request->ip(),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
                    'visited_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // Ignore visit log errors
        }

        return response()->json([
            'ok' => true,
            'already' => false,
            'message' => 'Terima kasih! Email Anda terdaftar untuk buletin pagi TIGAENAMPULUH.ONLINE.',
        ]);
    }
}
