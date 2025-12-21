<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Question;
use App\Models\Tag;
use App\Services\BadgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class QuestionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Feed & Lists
    |--------------------------------------------------------------------------
    */

    /**
     * Display the home / landing page with highlights.
     */
    public function home()
    {
        $feedQuestions = null;
        $followedTags = null;

        if (Auth::check()) {
            $user = Auth::user();
            $feedQuestions = $this->getFeedQuery()
                ->take(5)
                ->get();
            $followedTags = $user->getFollowedTagsWithStats();
        }

        $topQuestions = Question::with(['author', 'tags'])
            ->withCount(['answers', 'attachments'])
            ->orderBy('answers_count', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentQuestions = Question::with(['author', 'tags'])
            ->withCount(['answers', 'attachments'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $popularTags = Tag::withCount('questions')
            ->orderBy('questions_count', 'desc')
            ->take(10)
            ->get();

        return view('pages.questions.home', compact('topQuestions', 'recentQuestions', 'popularTags', 'feedQuestions', 'followedTags'));
    }

    /**
     * Display the personalized feed.
     */
    public function index()
    {
        $questions = $this->getFeedQuery()
            ->paginate(10);

        return view('pages.questions.feed', compact('questions'));
    }

    /**
     * Get the query builder for the personalized feed.
     */
    private function getFeedQuery()
    {
        $user = Auth::user();

        $query = Question::with(['author', 'tags'])
            ->withCount(['attachments', 'answers']);

        if ($user) {
            $query->where(function ($q) use ($user) {
                $followedTagIds = $user->followedTags()->pluck('tag.id');
                $followedQuestionIds = $user->followedQuestions()->pluck('question.id');

                // If user follows nothing, show nothing (feed should be empty)
                if ($followedTagIds->isEmpty() && $followedQuestionIds->isEmpty()) {
                    $q->whereRaw('1 = 0');

                    return;
                }

                // Filter by followed tags or questions
                $q->whereHas('tags', fn ($subQ) => $subQ->whereIn('tag.id', $followedTagIds))
                    ->orWhereIn('question.id', $followedQuestionIds);
            });
        }

        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Display top questions ordered by vote score, then answer count.
     */
    public function top()
    {
        $questions = Question::with('author')
            ->withCount(['answers', 'attachments'])
            ->withCount(['votes as upvotes' => fn ($q) => $q->where('is_positive', true)])
            ->withCount(['votes as downvotes' => fn ($q) => $q->where('is_positive', false)])
            ->get()
            ->map(function ($q) {
                $q->vote_score = ($q->upvotes ?? 0) - ($q->downvotes ?? 0);

                return $q;
            })
            ->sortBy([
                ['vote_score', 'desc'],
                ['answers_count', 'desc'],
            ])
            ->values();

        // Manual pagination
        $page = request()->get('page', 1);
        $perPage = 20;
        $questions = new \Illuminate\Pagination\LengthAwarePaginator(
            $questions->forPage($page, $perPage),
            $questions->count(),
            $perPage,
            $page,
            ['path' => request()->url()]
        );

        return view('pages.questions.top', compact('questions'));
    }

    /**
     * Display the most recent questions.
     */
    public function recent()
    {
        $questions = Question::with(['author', 'tags'])
            ->withCount(['attachments', 'answers'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('pages.questions.recent', compact('questions'));
    }

    /**
     * Redirect to a random question.
     */
    public function random()
    {
        // More efficient random selection for larger tables
        $count = Question::count();

        if ($count === 0) {
            return redirect()->route('home')->with('error', 'No questions available yet.');
        }

        $question = Question::skip(rand(0, $count - 1))->first();

        return redirect()->route('questions.show', ['id' => $question->id]);
    }

    /**
     * Display the current user's questions.
     */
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

    /*
    |--------------------------------------------------------------------------
    | CRUD Operations
    |--------------------------------------------------------------------------
    */

    /**
     * Show the form for creating a new question.
     */
    public function create()
    {
        Gate::authorize('create', Question::class);

        $allTags = Tag::orderBy('name')->get();

        return view('pages.questions.create', compact('allTags'));
    }

    /**
     * Store a newly created question in storage.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        Gate::authorize('create', Question::class);

        $validated = $this->validateQuestion($request);

        $question = new Question;
        $question->title = $validated['title'];
        $question->body = $validated['body'];
        $question->author_id = Auth::id();
        $question->save();

        if ($request->has('tags')) {
            $question->tags()->attach($request->input('tags'));
        }

        if ($request->hasFile('attachment')) {
            $this->storeAttachment($question, $request->file('attachment'));
        }

        // Badge logic: check after question creation
        $user = Auth::user();
        if ($user) {
            app(BadgeService::class)->checkAndAwardBadges($user);
        }

        return redirect()->route('questions.show', $question->id)
            ->with('success', 'Question posted successfully');
    }

    /**
     * Display the specified question.
     */
    public function show($id)
    {
        $question = Question::with(['author', 'attachments', 'tags'])->findOrFail($id);

        $highlightedAnswerId = null;
        if (request()->filled('answer')) {
            $highlightedAnswerId = $question->answers()
                ->where('id', request('answer'))
                ->value('id'); // null if invalid
        }

        // Paginate question comments
        $questionComments = $question->comments()
            ->with('author')
            ->latest()
            ->paginate(6, ['*'], 'q_page');

        $answersQuery = $question->answers()
            ->with(['author', 'comments.author', 'votes']);

        $acceptedId = $question->accepted_answer_id;
        $answers = $answersQuery->get();

        $answers = $answers->sortByDesc(function ($a) use ($acceptedId) {
            if ($a->id === $acceptedId) {
                return PHP_INT_MAX;
            }

            return $a->vote_score;
        })->values();

        $question->setRelation('answers', $answers);

        foreach ($answers as $answer) {
            $comments = $answer->comments->sortByDesc('created_at');
            $page = request()->get('a_page_'.$answer->id, 1);
            $perPage = 6;
            $answer->paginatedComments = new \Illuminate\Pagination\LengthAwarePaginator(
                $comments->forPage($page, $perPage),
                $comments->count(),
                $perPage,
                $page,
                ['pageName' => 'a_page_'.$answer->id, 'path' => request()->url()]
            );
        }

        return view('pages.questions.show', compact('question', 'questionComments', 'answers', 'highlightedAnswerId'));
    }

    /**
     * Show the form for editing the specified question.
     */
    public function edit($id)
    {
        $question = Question::with(['attachments', 'tags'])->findOrFail($id);

        Gate::authorize('update', $question);

        $allTags = Tag::orderBy('name')->get();
        $selectedTagIds = $question->tags->pluck('id')->toArray();

        return view('pages.questions.edit', compact('question', 'allTags', 'selectedTagIds'));
    }

    /**
     * Update the specified question in storage.
     */
    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);

        Gate::authorize('update', $question);

        $validated = $this->validateQuestion($request);

        $question->title = $validated['title'];
        $question->body = $validated['body'];
        $question->save();

        // Sync tags
        $question->tags()->sync($request->input('tags', []));

        // Handle attachment replacement
        if ($request->hasFile('attachment')) {
            $this->deleteAttachments($question);
            $this->storeAttachment($question, $request->file('attachment'));
        }

        return redirect()->route('questions.show', $question->id)->with('success', 'Question updated successfully');
    }

    /**
     * Remove the specified question from storage.
     */
    public function destroy($id)
    {
        $question = Question::findOrFail($id);

        Gate::authorize('delete', $question);

        $this->deleteAttachments($question);
        $question->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Question deleted successfully',
                'redirect' => route('questions.mine'),
            ]);
        }

        return redirect()->route('questions.mine')
            ->with('success', 'Question deleted successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Validate the request data for questions.
     */
    private function validateQuestion(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tag,id',
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
    }

    /**
     * Store an attachment for a question.
     */
    private function storeAttachment(Question $question, $file)
    {
        $result = FileController::upload('attachments', $question->id, $file);

        if (! $result['success']) {
            return;
        }

        $attachment = new Attachment;
        $attachment->question_id = $question->id;
        $attachment->file_path = $result['fileName'];
        $attachment->save();
    }

    /**
     * Delete all attachments for a question.
     */
    private function deleteAttachments(Question $question)
    {
        foreach ($question->attachments as $attachment) {
            FileController::delete('attachments', $attachment->file_path);
            $attachment->delete();
        }
    }
}
