<?php
// app/Http/Middleware/HandleInertiaRequests.php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Data ini tersedia di SEMUA halaman Vue via usePage()
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),

            // User yang sedang login
            'auth' => [
                'user' => $request->user()?->only([
                    'id', 'name', 'email', 'avatar', 'role'
                ]),
            ],

            // Flash messages
            'flash' => [
                'success' => session('success'),
                'error'   => session('error'),
                'warning' => session('warning'),
            ],

            // Route helper untuk frontend (Ziggy)
            'ziggy' => fn() => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
        ];
    }
}