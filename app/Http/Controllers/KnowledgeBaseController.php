<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KnowledgeBaseController extends Controller
{
    /**
     * Display the Knowledge Base interface.
     */
    public function index(Request $request)
{
    $portal = $request->get('portal', 'client');
    $active = 'service-desk';

    $articles = Article::latest()->get();

    // Group or count directly via Eloquent
    $categories = [
        'General'  => $articles->where('category', 'General')->count(),
        'HR'       => $articles->where('category', 'HR')->count(),
        'Finance'  => $articles->where('category', 'Finance')->count(),
        'Security' => $articles->where('category', 'Security')->count(),
    ];

    return view('service.knowledgebase', compact('articles', 'categories', 'portal', 'active'));
}

    /**
     * Store a newly created KB Article in the database.
     */
    public function store(Request $request)
    {
        // 1. Validate Form Inputs
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'content'       => 'required|string',
            'category'      => 'nullable|string|in:General,HR,Finance,Security',
            'target_module' => 'nullable|string|max:100',
            'tags'          => 'nullable|string|max:255',
        ]);

        try {
            // 2. Persist to Database using Eloquent

            Article::create([
                'title'         => $validated['title'],
                'content'       => $validated['content'],
                'category'      => $validated['category'] ?? 'General',
                'target_module' => $validated['target_module'] ?? 'General Ops',
                'tags'          => $validated['tags'] ?? null,
                'user_id'       => Auth::id() ?? 1,
                'author_name'   => Auth::user()->name ?? 'IT Sec Ops', // <--- Pass the author name here
                'view_count'    => 0,
            ]);

            return redirect()
                ->route('client.itsm.service-desk.knowledgebase')
                ->with('success', 'Article successfully created and published to Knowledge Base.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'An error occurred while saving the article: ' . $e->getMessage());
        }
    }

    /**
 * Update the specified KB article.
 */
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'title'         => 'required|string|max:255',
        'content'       => 'required|string',
        'category'      => 'required|string',
        'target_module' => 'nullable|string|max:255',
        'tags'          => 'nullable|string|max:255',
    ]);

    try {
        $article = Article::findOrFail($id);
        $article->update([
            'title'         => $validated['title'],
            'content'       => $validated['content'],
            'category'      => $validated['category'],
            'target_module' => $validated['target_module'] ?? $article->target_module,
            'tags'          => $validated['tags'] ?? $article->tags,
        ]);

        return redirect()
            ->route('client.itsm.service-desk.knowledgebase')
            ->with('success', 'Article updated successfully.');
    } catch (\Exception $e) {
        return back()->with('error', 'Failed to update article: ' . $e->getMessage());
    }
}

/**
 * Remove the specified article from database storage.
 */
public function destroy($id)
{
    try {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()
            ->route('client.itsm.service-desk.knowledgebase')
            ->with('success', 'Article permanently deleted.');
    } catch (\Exception $e) {
        return back()->with('error', 'Failed to delete article: ' . $e->getMessage());
    }
}
}