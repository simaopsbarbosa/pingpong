<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with('author')->orderBy('created_at', 'desc')->get();
        return view('pages.feed', compact('questions'));
    }

    public function create()
    {
        return view('pages.questions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $question = new Question();
        $question->title = $validated['title'];
        $question->body = $validated['body'];
        $question->author_id = Auth::id();
        $question->save();

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');
            
            $attachment = new Attachment();
            $attachment->question_id = $question->id;
            $attachment->file_path = $path;
            $attachment->save();
        }

        return redirect()->route('feed')->with('success', 'Question posted successfully!');
    }

    public function show($id)
    {
        $question = Question::with(['author', 'attachments'])->findOrFail($id);
        return view('pages.questions.show', compact('question'));
    }
}
