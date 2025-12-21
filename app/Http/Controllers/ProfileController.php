<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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

        // Eager load badges with pivot data
        $user->load(['badges' => function ($query) {
            $query->orderByPivot('awarded_at', 'desc');
        }]);

        $answerCount = $user->answers()->count();
        $questionCount = $user->questions()->count();

        // Get followed questions and tags (only for own profile)
        $followedQuestions = collect();
        $followedTags = collect();

        if (Auth::check() && Auth::id() === $user->id) {
            $followedQuestions = $user->getRecentFollowedQuestions();
            $followedTags = $user->getFollowedTagsWithStats();
        }

        return view('pages.profile.index', [
            'user' => $user,
            'answerCount' => $answerCount,
            'questionCount' => $questionCount,
            'followedQuestions' => $followedQuestions,
            'followedTags' => $followedTags,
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

        return view('pages.profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile.
     *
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

        if ($request->has('preferences')) {
            $user->notification_preferences = $request->input('preferences');
        }
        
        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $result = FileController::upload('avatars', $user->id, $file);

            if ($result['success']) {
                // Delete old avatar if exists
                $oldAvatar = $user->getRawOriginal('avatar_url');
                if ($oldAvatar) {
                    FileController::delete('avatars', $oldAvatar);
                }
                $user->avatar_url = $result['fileName'];
            }
        }

        $user->save();

        return redirect()->route('profile')
            ->with('success', 'Profile updated successfully');
    }

    /**
     * Show all badges for a user.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function showBadges($id)
    {
        $user = User::findOrFail($id);

        // Eager load badges with pivot data
        $user->load(['badges' => function ($query) {
            $query->orderByPivot('awarded_at', 'desc');
        }]);

        return view('pages.profile.badges', [
            'user' => $user,
        ]);
    }

    /**
     * Delete the user's account.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Logout first
        Auth::logout();

        // Delete user (cascade set null in DB will handle content)
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Your account has been deleted.');
    }
}
