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

    public function update(Request $request, $id)
    {
        $answer = Answer::findOrFail($id);

        if ((int)$answer->author_id !== (int)Auth::id() && !Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'body' => 'required|string|max:65535|min:5',
        ]);

        $answer->body = $validated['body'];
        $answer->save();

        return redirect()->route('questions.show', $answer->question_id)->with('success', 'Answer updated successfully!');
    }
    
    public function destroy($id)
    {
        $answer = Answer::findOrFail($id);

        if ($answer->author_id !== Auth::id() && !Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $questionId = $answer->question_id;
        $answer->delete();

        return redirect()->route('questions.show', $questionId)
            ->with('success', 'Answer deleted successfully.');
    }
}