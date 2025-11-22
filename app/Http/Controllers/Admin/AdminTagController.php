<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\TagSynonym;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;

class AdminTagController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of tags with optional search.
     * Access: ADM (via middleware)
     */
    public function index(Request $request)
    {
        $query = Tag::query()->withCount(['questions', 'followers']);

        // Search by tag name or synonyms
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhereHas('synonyms', function($sq) use ($search) {
                      $sq->where('name', 'ILIKE', "%{$search}%");
                  });
            });
        }

        // Order options
        $orderBy = $request->get('order_by', 'name');
        $orderDir = $request->get('order_dir', 'asc');

        switch ($orderBy) {
            case 'questions':
                $query->orderBy('questions_count', $orderDir);
                break;
            case 'followers':
                $query->orderBy('followers_count', $orderDir);
                break;
            default:
                $query->orderBy('name', $orderDir);
                break;
        }

        $tags = $query->paginate(20);

        return view('admin.tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new tag.
     * Access: ADM
     */
    public function create()
    {
        $this->authorize('create', Tag::class);
        
        return view('admin.tags.create');
    }

    /**
     * Store a newly created tag in storage.
     * Access: ADM
     */
    public function store(Request $request)
    {
        $this->authorize('create', Tag::class);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'synonyms' => 'nullable|string',
        ]);

        // Manual uniqueness check for schema-prefixed table
        $exists = Tag::where('name', strtolower(trim($request->name)))->exists();
        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'The name has already been taken.']);
        }

        DB::beginTransaction();
        try {
            // Create the tag
            $tag = Tag::create([
                'name' => strtolower(trim($validated['name'])),
            ]);

            // Add synonyms if provided
            if ($request->filled('synonyms')) {
                $synonyms = array_filter(array_map('trim', explode(',', $validated['synonyms'])));
                foreach ($synonyms as $synonym) {
                    TagSynonym::create([
                        'tag_id' => $tag->id,
                        'name' => strtolower($synonym),
                    ]);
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
     * Display the specified tag.
     * Access: ADM
     */
    public function show(Tag $tag)
    {
        $this->authorize('view', $tag);

        // Load relationships
        $tag->loadCount(['questions', 'followers']);
        $tag->load('synonyms');

        // Get recent questions using this tag
        $recentQuestions = $tag->questions()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.tags.show', compact('tag', 'recentQuestions'));
    }

    /**
     * Show the form for editing the specified tag.
     * Access: ADM
     */
    public function edit(Tag $tag)
    {
        $this->authorize('update', $tag);
        
        $tag->load('synonyms');
        
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * Update the specified tag in storage.
     * Access: ADM
     */
    public function update(Request $request, Tag $tag)
    {
        $this->authorize('update', $tag);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'synonyms' => 'nullable|string',
        ]);

        // Manual uniqueness check for schema-prefixed table
        $exists = Tag::where('name', strtolower(trim($request->name)))
            ->where('id', '!=', $tag->id)
            ->exists();
        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'The name has already been taken.']);
        }

        DB::beginTransaction();
        try {
            // Update tag name
            $tag->name = strtolower(trim($validated['name']));
            $tag->save();

            // Update synonyms
            if ($request->has('synonyms')) {
                // Delete existing synonyms
                $tag->synonyms()->delete();

                // Add new synonyms
                if ($request->filled('synonyms')) {
                    $synonyms = array_filter(array_map('trim', explode(',', $validated['synonyms'])));
                    foreach ($synonyms as $synonym) {
                        TagSynonym::create([
                            'tag_id' => $tag->id,
                            'name' => strtolower($synonym),
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.tags.show', $tag)
                ->with('success', "Tag '{$tag->name}' updated successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to update tag: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified tag from storage.
     * Access: ADM
     */
    public function destroy(Tag $tag)
    {
        $this->authorize('delete', $tag);

        $tagName = $tag->name;
        $questionsCount = $tag->questions()->count();

        if ($questionsCount > 0) {
            return back()
                ->withErrors(['error' => "Cannot delete tag '{$tagName}' because it is used by {$questionsCount} question(s). Consider merging it instead."]);
        }

        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', "Tag '{$tagName}' has been deleted.");
    }

    /**
     * Show the form for merging tags.
     * Access: ADM
     */
    public function showMergeForm(Tag $tag)
    {
        $this->authorize('merge', Tag::class);

        // Get all other tags as potential merge targets
        $availableTags = Tag::where('id', '!=', $tag->id)
            ->orderBy('name')
            ->get();

        return view('admin.tags.merge', compact('tag', 'availableTags'));
    }

    /**
     * Merge a tag into another tag.
     * Access: ADM
     */
    public function merge(Request $request, Tag $tag)
    {
        $this->authorize('merge', Tag::class);

        $validated = $request->validate([
            'target_tag_id' => 'required|different:id',
        ]);

        // Manual existence check for schema-prefixed table
        if (!Tag::where('id', $validated['target_tag_id'])->exists()) {
            return back()->
                withErrors(['target_tag_id' => 'The selected target tag is invalid.']);
        }

        $targetTag = Tag::findOrFail($validated['target_tag_id']);

        if ($tag->id === $targetTag->id) {
            return back()
                ->withErrors(['error' => 'Cannot merge a tag into itself.']);
        }

        DB::beginTransaction();
        try {
            $sourceTagName = $tag->name;
            $targetTagName = $targetTag->name;

            // Perform the merge
            $tag->mergeInto($targetTag);

            DB::commit();

            return redirect()
                ->route('admin.tags.show', $targetTag)
                ->with('success', "Tag '{$sourceTagName}' has been successfully merged into '{$targetTagName}'.");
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
        $this->authorize('manageSynonyms', Tag::class);

        $validated = $request->validate([
            'synonym' => 'required|string|max:100',
        ]);

        // Manual uniqueness check for schema-prefixed table
        $exists = TagSynonym::where('name', strtolower(trim($request->synonym)))->exists();
        if ($exists) {
            return back()
                ->withErrors(['synonym' => 'The synonym has already been taken.']);
        }

        try {
            TagSynonym::create([
                'tag_id' => $tag->id,
                'name' => strtolower(trim($validated['synonym'])),
            ]);

            return redirect()
                ->route('admin.tags.show', $tag)
                ->with('success', "Synonym added successfully.");
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'Failed to add synonym: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove a synonym from a tag.
     * Access: ADM
     */
    public function removeSynonym(Request $request, Tag $tag, string $synonymName)
    {
        $this->authorize('manageSynonyms', Tag::class);

        try {
            TagSynonym::where('tag_id', $tag->id)
                ->where('name', $synonymName)
                ->delete();

            return redirect()
                ->route('admin.tags.show', $tag)
                ->with('success', "Synonym removed successfully.");
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'Failed to remove synonym: ' . $e->getMessage()]);
        }
    }
}
