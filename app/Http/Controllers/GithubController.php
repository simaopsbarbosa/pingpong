<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class GithubController extends Controller
{
    public function redirect() {
        return Socialite::driver('github')->redirect();
    }

    public function callbackGithub() {
        try {
            $githubUser = Socialite::driver('github')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'GitHub login failed. Please try again.');
        }

        $user = User::where('github_id', $githubUser->getId())->first();

        if (!$user && $githubUser->getEmail()) {
            $user = User::where('email', $githubUser->getEmail())->first();
            
            if ($user) {
                $user->github_id = $githubUser->getId();
                $user->save();
            }
        }

        if (!$user) {
            
            $autoUsername = $githubUser->getNickname() ?? explode('@', $githubUser->getEmail())[0];
            
            if (User::where('username', $autoUsername)->exists()) {
                $autoUsername .= '_' . Str::random(5);
            }

            $new_user = User::create([
                'username' => $autoUsername,
                'display_name' => $githubUser->getName() ?? $githubUser->getNickname(),
                'email' => $githubUser->getEmail(), // Note: Needs handling if email is null
                'github_id' => $githubUser->getId(),
                'password' => null,
                'reputation' => 0,
                'role' => 'Member',
            ]);

            Auth::login($new_user);
        } else {
            Auth::login($user);
        }

        return redirect()->intended(route('home'));
    }
}