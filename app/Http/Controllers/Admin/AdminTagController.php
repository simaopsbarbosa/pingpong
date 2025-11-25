<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AdminTagController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of tags with optional search.
     * Access: ADM (via middleware)
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Tag::class);

        $query = Tag::query()->withCount('questions');

        // Search by tag name or synonym
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhereRaw('id IN (SELECT tag_id FROM tag_synonym WHERE name ILIKE ?)', ["%{$search}%"]);
            });
        }

        // Order by question count (most popular first) or alphabetically
        $orderBy = $request->get('order_by', 'popularity');
        if ($orderBy === 'popularity') {
            $query->orderBy('questions_count', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $tags = $query->paginate(20);

        return view('pages.admin.tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new tag.
     * Access: ADM
     */
    public function create()
    {
        $this->authorize('create', Tag::class);
        
        return view('pages.admin.tags.create');
    }

    /**
     * Store a newly created tag in storage.
     * Access: ADM
     */
    public function store(Request $request)
    {
        $this->authorize('create', Tag::class);

        $validated = $request->validate([
            'name' => 'required|string|max:250|unique:tag',
            'synonyms' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $tag = Tag::create([
                'name' => strtolower(trim($validated['name'])),
            ]);

            // Add synonyms if provided
            if (!empty($validated['synonyms'])) {
                $synonyms = array_filter(array_map('trim', explode(',', $validated['synonyms'])));
                foreach ($synonyms as $synonym) {
                    $tag->addSynonym($synonym);
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.tags.show', $tag)
                ->with('success', "Tag '{$tag->name}' created successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to create tag: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified tag with its details.
     * Access: ADM
     */
    public function show(Tag $tag)
    {
        $this->authorize('view', $tag);

        // Load relationships
        $tag->loadCount('questions');

        // Get recent questions with this tag
        $recentQuestions = $tag->questions()
            ->with('author')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('pages.admin.tags.show', compact('tag', 'recentQuestions'));
    }

    /**
     * Show the form for editing the specified tag.
     * Access: ADM
     */
    public function edit(Tag $tag)
    {
        $this->authorize('update', $tag);
        
        return view('pages.admin.tags.edit', compact('tag'));
    }

    /**
     * Update the specified tag in storage.
     * Access: ADM
     */
    public function update(Request $request, Tag $tag)
    {
        $this->authorize('update', $tag);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:250', Rule::unique('tag')->ignore($tag->id)],
        ]);

        $tag->update([
            'name' => strtolower(trim($validated['name'])),
        ]);

        return redirect()
            ->route('admin.tags.show', $tag)
            ->with('success', "Tag '{$tag->name}' updated successfully.");
    }

    /**
     * Remove the specified tag from storage.
     * This will also remove all associations with questions.
     * Access: ADM
     */
    public function destroy(Tag $tag)
    {
        $this->authorize('delete', $tag);

        $tagName = $tag->name;
        $questionCount = $tag->questions()->count();

        DB::beginTransaction();
        try {
            // Remove all question associations
            DB::table('question_tag')->where('tag_id', $tag->id)->delete();
            
            // Remove all tag follows
            DB::table('tag_follow')->where('tag_id', $tag->id)->delete();
            
            // Remove all synonyms
            DB::table('tag_synonym')->where('tag_id', $tag->id)->delete();
            
            // Delete the tag
            $tag->delete();

            DB::commit();

            $message = "Tag '{$tagName}' has been deleted.";
            if ($questionCount > 0) {
                $message .= " It was removed from {$questionCount} question(s).";
            }

            return redirect()
                ->route('admin.tags.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors([
                'error' => "Failed to delete tag: " . $e->getMessage()
            ]);
        }
    }

    /**
     * Show the merge form for tags.
     * Access: ADM
     */
    public function showMergeForm(Tag $tag)
    {
        $this->authorize('merge', Tag::class);

        $tag->loadCount('questions');
        
        // Get all other tags for the dropdown
        $availableTags = Tag::where('id', '!=', $tag->id)
            ->withCount('questions')
            ->orderBy('name')
            ->get();

        return view('pages.admin.tags.merge', compact('tag', 'availableTags'));
    }

    /**
     * Merge the source tag into the target tag.
     * Access: ADM
     */
    public function merge(Request $request, Tag $tag)
    {
        $this->authorize('merge', Tag::class);

        $validated = $request->validate([
            'target_tag_id' => 'required|exists:tag,id|different:' . $tag->id,
        ]);

        $targetTag = Tag::findOrFail($validated['target_tag_id']);
        $sourceTagName = $tag->name;
        $sourceTagId = $tag->id;

        DB::beginTransaction();
        try {
            // Get all questions with the source tag
            $questions = $tag->questions()->get();

            foreach ($questions as $question) {
                // Check if the question already has the target tag
                if (!$question->tags()->where('tag_id', $targetTag->id)->exists()) {
                    // Add the target tag
                    $question->tags()->attach($targetTag->id);
                }
                // Remove the source tag
                $question->tags()->detach($sourceTagId);
            }

            // Move synonyms from source to target (avoid duplicates)
            $sourceSynonyms = DB::table('tag_synonym')
                ->where('tag_id', $sourceTagId)
                ->pluck('name');
            
            foreach ($sourceSynonyms as $synonym) {
                // Check if synonym doesn't already exist for target
                $exists = DB::table('tag_synonym')
                    ->where('tag_id', $targetTag->id)
                    ->where('name', $synonym)
                    ->exists();
                    
                if (!$exists) {
                    DB::table('tag_synonym')
                        ->where('tag_id', $sourceTagId)
                        ->where('name', $synonym)
                        ->update(['tag_id' => $targetTag->id]);
                } else {
                    // Delete duplicate synonym
                    DB::table('tag_synonym')
                        ->where('tag_id', $sourceTagId)
                        ->where('name', $synonym)
                        ->delete();
                }
            }

            // Add source tag name as synonym to target tag if it doesn't conflict
            if ($sourceTagName && $sourceTagName !== $targetTag->name) {
                try {
                    $targetTag->addSynonym($sourceTagName);
                } catch (\Exception $e) {
                    // Synonym already exists or conflicts, ignore
                }
            }

            // Delete the source tag
            $tag->delete();

            DB::commit();

            return redirect()
                ->route('admin.tags.show', $targetTag)
                ->with('success', "Tag '{$sourceTagName}' has been merged into '{$targetTag->name}'.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'Failed to merge tags: ' . $e->getMessage()]);
        }
    }

    /**
     * Add a synonym to a tag.
     * Access: ADM
     */
    public function addSynonym(Request $request, Tag $tag)
    {
        $this->authorize('manageSynonyms', $tag);

        $validated = $request->validate([
            'synonym' => 'required|string|max:250',
        ]);

        try {
            $synonym = strtolower(trim($validated['synonym']));
            $tag->addSynonym($synonym);

            return back()->with('success', "Synonym '{$synonym}' added successfully.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove a synonym from a tag.
     * Access: ADM
     */
    public function removeSynonym(Request $request, Tag $tag)
    {
        $this->authorize('manageSynonyms', $tag);

        $validated = $request->validate([
            'synonym' => 'required|string|max:250',
        ]);

        try {
            $synonym = strtolower(trim($validated['synonym']));
            
            $deleted = DB::table('tag_synonym')
                ->where('tag_id', $tag->id)
                ->where('name', $synonym)
                ->delete();

            if ($deleted) {
                return back()->with('success', "Synonym '{$synonym}' removed successfully.");
            } else {
                return back()->withErrors(['error' => "Synonym '{$synonym}' not found."]);
            }
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
