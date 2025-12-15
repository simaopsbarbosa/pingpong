<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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

        return view('pages.profile', [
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

        return view('pages.profile-edit', [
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

        return view('pages.badges', [
            'user' => $user,
        ]);
    }

    /**
     * Show reputation history for a user.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function showReputation($id)
    {
        $user = User::findOrFail($id);

        // Get all reputation history for chart (not paginated)
        $allHistory = $user->reputationHistory()
            ->orderBy('created_at', 'asc')
            ->get();

        // Get paginated history for the timeline (5 per page)
        $history = $user->reputationHistory()
            ->with(['question', 'answer.question'])
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('pages.reputation-history', [
            'user' => $user,
            'history' => $history,
            'allHistory' => $allHistory,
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
