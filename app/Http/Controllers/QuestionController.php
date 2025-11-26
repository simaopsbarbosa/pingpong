<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Attachment;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class QuestionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get IDs of tags the user follows
        $followedTagIds = $user->followedTags()->pluck('tag.id');
        
        // Get IDs of questions the user follows
        $followedQuestionIds = $user->followedQuestions()->pluck('question.id');
        
        // Build personalized feed query
        $questions = Question::with(['author', 'tags'])
            ->withCount('attachments')
            ->where(function ($query) use ($followedTagIds, $followedQuestionIds) {
                // Include questions with followed tags
                if ($followedTagIds->isNotEmpty()) {
                    $query->whereHas('tags', function ($q) use ($followedTagIds) {
                        $q->whereIn('tag.id', $followedTagIds);
                    });
                }
                
                // Include followed questions
                if ($followedQuestionIds->isNotEmpty()) {
                    $query->orWhereIn('question.id', $followedQuestionIds);
                }
                
                // If user doesn't follow anything, show all questions
                if ($followedTagIds->isEmpty() && $followedQuestionIds->isEmpty()) {
                    // Return all questions by not adding any conditions
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('pages.feed', compact('questions'));
    }

    public function create()
    {
        $allTags = Tag::orderBy('name')->get();
        return view('pages.questions.create', compact('allTags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tag,id',
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $question = new Question();
            $question->title = $validated['title'];
            $question->body = $validated['body'];
            $question->author_id = Auth::id();
            $question->save();

            // Attach tags if provided
            if ($request->has('tags')) {
                $question->tags()->attach($request->input('tags'));
            }

            if ($request->hasFile('attachment')) {
                $path = $request->file('attachment')->store('attachments', 'public');
                
                $attachment = new Attachment();
                $attachment->question_id = $question->id;
                $attachment->file_path = $path;
                $attachment->save();
            }
        });

        return redirect()->route('feed')->with('success', 'Question posted successfully!');
    }

    public function show($id)
    {
        $question = Question::with(['author', 'attachments', 'tags', 'answers' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }, 'answers.author'])->findOrFail($id);
        return view('pages.questions.show', compact('question'));
    }

    public function edit($id)
    {
        $question = Question::with(['attachments', 'tags'])->findOrFail($id);

        Gate::authorize('update', $question);

        $allTags = Tag::orderBy('name')->get();
        $selectedTagIds = $question->tags->pluck('id')->toArray();

        return view('pages.questions.edit', compact('question', 'allTags', 'selectedTagIds'));
    }

    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);

        Gate::authorize('update', $question);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tag,id',
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        DB::transaction(function () use ($question, $validated, $request) {
            $question->title = $validated['title'];
            $question->body = $validated['body'];
            $question->save();

            // Update tags - sync will add new ones and remove old ones
            if ($request->has('tags')) {
                $question->tags()->sync($request->input('tags'));
            } else {
                $question->tags()->sync([]);
            }

            // Handle new attachment if uploaded
            if ($request->hasFile('attachment')) {
                // Delete old attachments from storage
                foreach ($question->attachments as $attachment) {
                    Storage::disk('public')->delete($attachment->file_path);
                    $attachment->delete();
                }

                // Store new attachment
                $path = $request->file('attachment')->store('attachments', 'public');
                
                $attachment = new Attachment();
                $attachment->question_id = $question->id;
                $attachment->file_path = $path;
                $attachment->save();
            }
        });

        return redirect()->route('questions.show', $question->id)->with('success', 'Question updated successfully!');
    }

    public function top()
    {
        $questions = Question::with('author')
            ->withCount('answers')
            ->orderBy('answers_count', 'desc')
            ->orderBy('created_at', 'desc') 
            ->paginate(20);

        return view('pages.top', compact('questions'));
    }

    public function destroy($id)
    {
        $question = Question::findOrFail($id);

        Gate::authorize('delete', $question);

        DB::transaction(function () use ($question) {
            // Delete attachments from storage
            foreach ($question->attachments as $attachment) {
                Storage::disk('public')->delete($attachment->file_path);
            }

            $question->delete();
        });

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Question deleted successfully.',
                'redirect' => route('feed')
            ]);
        }

        return redirect()->route('feed')->with('success', 'Question deleted successfully.');
    }

    public function myQuestions()
    {
        $user = Auth::user();
        $questions = Question::where('author_id', $user->id)
            ->with(['tags'])
            ->withCount('answers')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.questions.my_questions', compact('questions'));
    }
}
