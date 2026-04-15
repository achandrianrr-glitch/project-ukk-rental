<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    /**
     * Redirect ke Google OAuth.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Callback dari Google OAuth.
     */
    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName() ?: 'Google User',
                'password' => Hash::make(Str::random(24)),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        if (! $user->hasRole('user')) {
            $user->assignRole('user');
        }

        Auth::login($user, true);

        request()->session()->regenerate();

        return redirect()->intended('/')
            ->with('success', 'Login Google berhasil.');
    }
}
