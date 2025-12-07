<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Show the user's profile page.
     *
     * @param  int|null  $id
     * @return \Illuminate\View\View
     */
    public function show($id = null)
    {
        if ($id) {
            $user = User::findOrFail($id);
        } else {
            $user = Auth::user();
        }

        $answerCount = $user->answers()->count(); 
        $questionCount = $user->questions()->count();

        // Get followed questions and tags (only for own profile)
        $followedQuestions = collect();
        $followedTags = collect();
        
        if (Auth::check() && Auth::id() === $user->id) {
            $followedQuestions = $user->followedQuestions()
                ->with(['author', 'tags'])
                ->withCount('answers')
                ->latest('created_at')
                ->take(5)
                ->get();
            
            $followedTags = $user->followedTags()
                ->withCount('questions')
                ->orderBy('name')
                ->get();
        }

        return view('pages.profile', [
            'user' => $user,
            'answerCount' => $answerCount,
            'questionCount' => $questionCount,
            'followedQuestions' => $followedQuestions,
            'followedTags' => $followedTags
        ]);
    }

    /**
     * Show the form for editing the user's profile.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        $user = Auth::user();
        
        return view('pages.profile-edit', [
            'user' => $user
        ]);
    }

    /**
     * Update the user's profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048'], // 2MB max
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        ]);

        // Update basic fields
        $user->display_name = $validated['display_name'];
        $user->bio = $validated['bio'] ?? null;
        $user->email = $validated['email'];

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if it exists
            if ($user->getRawOriginal('avatar_url') && Storage::disk('public')->exists($user->getRawOriginal('avatar_url'))) {
                Storage::disk('public')->delete($user->getRawOriginal('avatar_url'));
            }

            // Store new avatar
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar_url = $path;
        }

        $user->save();

        return redirect()->route('profile')
            ->with('success', 'Profile updated successfully!');
    }
}
