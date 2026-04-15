<?php

namespace App\Http\Middleware;

use App\Models\CartItem;
use App\Models\Notification;
use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    /**
     * Bagi data global untuk semua halaman Inertia.
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),

            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'avatar' => $user->avatar,
                    'role' => $user->getRoleNames()->first(),
                    'email_verified_at' => $user->email_verified_at,
                ] : null,
            ],

            'flash' => [
                'success' => fn() => $request->session()->get('success'),
                'error' => fn() => $request->session()->get('error'),
                'wishlist' => fn() => $request->session()->get('wishlist'),
            ],

            'notifications' => [
                'unread_count' => fn() => $user
                    ? Notification::query()
                    ->where('user_id', $user->id)
                    ->where('is_read', false)
                    ->count()
                    : 0,
            ],

            'cart' => [
                'count' => fn() => $user
                    ? CartItem::query()
                    ->where('user_id', $user->id)
                    ->where('expires_at', '>', now())
                    ->count()
                    : 0,
            ],

            'settings' => [
                'public' => fn() => Setting::query()
                    ->whereIn('key', [
                        'app_name',
                        'app_tagline',
                        'store_address',
                        'store_phone',
                        'store_email',
                        'store_lat',
                        'store_lng',
                        'wa_number',
                        'wa_greeting',
                        'instagram_url',
                        'facebook_url',
                        'tiktok_url',
                        'opening_hours',
                    ])
                    ->pluck('value', 'key'),
            ],

            'ziggy' => fn() => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
        ];
    }
}
