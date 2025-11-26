<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    /**
     * Follow or unfollow a question
     */
    public function toggleQuestionFollow($id)
    {
        $user = Auth::user();
        $question = Question::findOrFail($id);

        if ($user->followedQuestions()->where('question_id', $id)->exists()) {
            // Unfollow
            $user->followedQuestions()->detach($id);
            $message = 'Question unfollowed successfully.';
            $following = false;
        } else {
            // Follow
            $user->followedQuestions()->attach($id);
            $message = 'Question followed successfully.';
            $following = true;
        }

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'following' => $following
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Follow or unfollow a tag
     */
    public function toggleTagFollow($id)
    {
        $user = Auth::user();
        $tag = Tag::findOrFail($id);

        if ($user->followedTags()->where('tag_id', $id)->exists()) {
            // Unfollow
            $user->followedTags()->detach($id);
            $message = "Tag '{$tag->name}' unfollowed successfully.";
            $following = false;
        } else {
            // Follow
            $user->followedTags()->attach($id);
            $message = "Tag '{$tag->name}' followed successfully.";
            $following = true;
        }

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'following' => $following
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Show all tags with follow status
     */
    public function showTags()
    {
        $user = Auth::user();
        $followedTagIds = $user->followedTags()->pluck('tag.id')->toArray();
        
        $tags = Tag::withCount('questions')
            ->orderBy('name')
            ->get()
            ->map(function ($tag) use ($followedTagIds) {
                $tag->is_following = in_array($tag->id, $followedTagIds);
                return $tag;
            });

        return view('pages.tags.index', compact('tags'));
    }
}
