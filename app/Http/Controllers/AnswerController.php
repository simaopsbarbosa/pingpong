<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnswerController extends Controller
{
   
    public function store(Request $request, $question_id)
    {
      
        $validated = $request->validate([
            'body' => 'required|string|max:65535|min:5',
        ]);

        $question = Question::findOrFail($question_id);

        $answer = new Answer();
        $answer->body = $validated['body']; 
        $answer->question_id = $question->id;
        $answer->author_id = Auth::id();
        $answer->save();

        return redirect()->route('questions.show', $question->id)->with('success', 'Answer posted successfully!');
    }

    public function destroy($id)
    {
        $answer = Answer::findOrFail($id);

        if ($answer->author_id !== Auth::id() && !Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $questionId = $answer->question_id;
        $answer->delete();

        return back()->with('success', 'Answer deleted successfully.');
    }

    public function myAnswers()
    {
        $user = Auth::user();
        
        $answers = $user->answers()
            ->with('question')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.answers.my_answers', compact('answers'));
    }
} 