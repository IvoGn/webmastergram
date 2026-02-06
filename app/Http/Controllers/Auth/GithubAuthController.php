<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GithubAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('github')->redirect();
    }

    public function callback()
    {
        $githubUser = Socialite::driver('github')->user();

        $user = User::where('github_id', $githubUser->getId())->first();

        if (! $user && $githubUser->getEmail()) {
            $user = User::where('email', $githubUser->getEmail())->first();

            if ($user) {
                $user->update([
                    'github_id' => $githubUser->getId(),
                    'avatar_url' => $githubUser->getAvatar(),
                ]);
            }
        }

        if (! $user) {
            if (! $githubUser->getEmail()) {
                return redirect()
                    ->route('login')
                    ->withErrors(['email' => 'GitHub hat keine E-Mail geliefert. Bitte melde dich regulär an.']);
            }

            $base = Str::slug($githubUser->getNickname() ?: Str::before($githubUser->getEmail(), '@')) ?: 'user';
            $username = $base;
            $i = 1;
            while (User::where('username', $username)->exists()) {
                $username = $base.'-'.$i++;
            }

            $user = User::create([
                'name' => $githubUser->getName() ?: $username,
                'username' => $username,
                'email' => $githubUser->getEmail(),
                'github_id' => $githubUser->getId(),
                'avatar_url' => $githubUser->getAvatar(),
                'email_verified_at' => now(),
                'password' => bcrypt(Str::random(32)),
            ]);
        }

        Auth::login($user, true);

        return redirect()->intended('/dashboard');
    }
}
